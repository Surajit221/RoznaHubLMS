<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateReaderJob;
use App\Models\Course;
use App\Models\Reader;
use App\Models\ReaderLogs;
use App\Models\ReaderPage;
use App\Models\ReaderProgress;
use App\Models\ReaderSummaries;
use App\Models\ReaderVocab;
use App\Models\ReaderVocabulary;
use App\Models\Resource;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReaderController extends Controller
{
    public function reader_view($id, Request $request)
    {
        $reader = Reader::with(['pages', 'vocabularies'])->find($id);
        $lr = Resource::find($request->lid);
        $totalWords = 0;

        foreach ($reader->pages as $page) {
            $text = strip_tags($page->content);
            preg_match_all('/\p{L}+/u', $text, $matches);
            $totalWords += count($matches[0]);
        }

        // average 200 words/min
        $readingTime = ceil($totalWords / 200);
        return view('teacher.reader_book', compact('id', 'reader', 'lr', 'totalWords', 'readingTime'));
    }

    private function callOpenAI($prompt)
    {
        $apiKey = env('OPENAI_API_KEY');

        $data = [
            "model" => "gpt-5-mini",
            "input" => $prompt
        ];

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => "https://api.openai.com/v1/responses",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer $apiKey",
                "Content-Type: application/json"
            ],
            CURLOPT_POSTFIELDS => json_encode($data)
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            return ['error' => curl_error($ch)];
        }

        curl_close($ch);

        return json_decode($response, true);
    }

    function extractText($response)
    {
        foreach ($response['output'] as $item) {
            if ($item['type'] === 'message') {
                return $item['content'][0]['text'] ?? '';
            }
        }
        return '';
    }

    function getTotalWordLimit($level)
    {
        $map = [
            'Level 1' => [200, 250],   // Pre-A1–A1
            'Level 2' => [300, 400],   // A1–A2
            'Level 3' => [400, 500],   // A2
            'Level 4' => [500, 600],   // B1 (low)
            'Level 5' => [700, 800],   // B1–B2
            'Level 6' => [900, 1000],  // B2
            'university' => [1000, 1200], // B2+–C1
        ];

        return $map[$level] ?? [300, 400]; // default fallback
    }

    function getWordLimit($level)
    {
        $map = [
            'Level 1' => '200-250',
            'Level 2' => '300-400',
            'Level 3' => '400-500',
            'Level 4' => '500-600',
            'Level 5' => '700-800',
            'Level 6' => '900-1000',
            'university' => '1000-1200'
        ];

        return $map[$level] ?? '300-400';
    }

    function getPerPageWordLimit($level)
    {
        $map = [
            'Level 1' => '40-50',
            'Level 2' => '60-80',
            'Level 3' => '80-100',
            'Level 4' => '100-120',
            'Level 5' => '140-160',
            'Level 6' => '180-200',
            'university' => '200-240'
        ];

        return $map[$level] ?? '80-100';
    }

    public function checkProgress(Request $request)
    {
        $d = Resource::find($request->id);
        $progress = $d ? $d->progress : 0;
        $status = $d ? $d->job_status : 0;
        $path = $d ? $d->path : null;
        return compact('progress', 'status', 'path');
    }

    public function generateFullReader(Request $request)
    {
        $d = Resource::find($request->id);
        $d->progress = 0;
        $d->job_status = 'processing';
        $d->update();
        GenerateReaderJob::dispatch($request->id, $request->level, $request->title);

        return response()->json([
            'status' => 'processing'
        ]);
        // $id = 16;
        // return compact('id');
        $rand = rand(1, 3);
        $img = $this->imageApitest($request->title, $rand);
        $idata = $img['idata'];
        //return $idata[2]['webformatURL'];
        set_time_limit(300);

        $title = $request->title;
        $level = $request->level;
        $ttt = "";
        $icon = $idata['photos'][0]['src']['large'];

        // 1. Create Reader
        $reader = Reader::create([
            'title' => $title,
            'level' => $level
        ]);

        // 2. Generate Vocabulary
        $vocabPrompt = "
                Generate 5 CEFR $level vocabulary words for the topic: $title.

                Rules:
                - Words must match CEFR $level difficulty
                - Useful in a short story
                - Avoid difficult or rare words

                Return JSON:
                [
                {word, part_of_speech, definition, example, level}
                ]
                ";
        $vocabData = $this->callOpenAI($vocabPrompt);
        //return $vocabData;
        $text = $this->extractText($vocabData);
        $vocab = json_decode($text, true);
        if (!is_array($vocab)) {
            $vocab = [];
        }
        $words = '';
        foreach ($vocab as $word) {
            $imgg = $this->imageApitest($word['word'], 1);
            $idataa = $imgg['idata'] ?? [];

            $image = $idataa['photos'][0]['src']['large'] ?? null;

            $words .= ($word['word'] ?? '') . ', ';

            ReaderVocabulary::create([
                'reader_id' => $reader->id,
                'word' => $word['word'] ?? '',
                'definition' => $word['definition'] ?? '',
                'image' => $image
            ]);
        }

        $perPageLimit = $this->getPerPageWordLimit($level);

        // 3. Generate Pages
        for ($i = 1; $i <= 5; $i++) {
            $ii = $i - 1;
            $ww = $vocab[$ii]['word'] ?? '';

            $pagePrompt = "
                Write page $i of a CEFR $level graded reader.

                Title: $title
                Focus word: $ww

                STRICT RULES:
                - Write ONLY $perPageLimit words
                - Use simple vocabulary for $level
                - Include the focus word naturally
                - Keep sentences short

            Return JSON {title, text, image_prompt}
            ";

            $pageData = $this->callOpenAI($pagePrompt);
            $texts = $this->extractText($pageData);
            $pageData = json_decode($texts, true);
            if (!is_array($pageData)) {
                $pageData = [
                    'title' => "Page $i",
                    'text' => '',
                    'image_prompt' => $title
                ];
            }
            // return $pageData;

            // $query = urlencode($pageData['image_prompt'] ?? $title);

            // $idata = $this->imageApitest($query, 1);
            // $idata = $idata['idata'] ?? [];
            $mediumImage = $idata['photos'][$i]['src']['large'] ?? null;


            // return compact('idata', 'mediumImage');
            if ($icon == "" && $mediumImage) {
                $icon = $mediumImage;
            }

            ReaderPage::create([
                'reader_id' => $reader->id,
                'page_number' => $i,
                'title' => $pageData['title'] ?? '',
                'content' => $pageData['text'] ?? '',
                'image_prompt' => $pageData['image_prompt'] ?? '',
                'image' => $mediumImage
            ]);
            $totalWords = str_word_count($ttt);
            $totalLimit = $this->getWordLimit($level);
            $ttt .= $pageData['text'];
        }
        $rr = Resource::find($request->id);
        if ($rr != null) {
            $rr->content = $ttt;
            $rr->cover = $icon;
            $rr->path = $reader->id;
            $rr->update();
        }
        return response()->json(['message' => 'Reader Generated', 'id' => $reader->id]);
    }

    public function getReader($id)
    {
        $reader = Reader::with(['pages', 'vocabularies'])->find($id);
        return response()->json($reader);
    }

    public function saveProgress(Request $request)
    {
        $pages = ReaderPage::where('reader_id', $request->reader_id)->count();
        $progress = ReaderProgress::firstOrNew([
            'reader_id' => $request->reader_id,
            'user_id'   => $request->uid
        ]);

        // Always update current_page
        $progress->current_page = $request->page;
        $progress->start_time = date('Y-m-d H:i:s');

        // Update page_read only if new page is greater
        if ($request->page > ($progress->page_read ?? 0)) {
            $progress->page_read = $request->page;
        }
        if ($request->total_seconds) {
            $progress->total_seconds = $request->total_seconds;
        }
        if ($request->end_time) {
            $progress->end_time = date('Y-m-d H:i:s');
        }

        if ($request->page == $pages) {
            $progress->completed = 1;
            $progress->complete_at = date('Y-m-d H:i:s');
        }

        if ($request->type == 'audio_use') {
            $progress->audio_use = 1;
        }
        if ($request->type == 'glossary_clicks') {
            $progress->glossary_clicks = 1;
        }
        if ($request->type == 'word_know' && $progress->word_know < $request->word) {
            $progress->word_know += 1;
        }

        $progress->save();

        return compact('progress');
    }

    public function saveSummaries(Request $request)
    {
        $d = new ReaderSummaries();
        $d->reader_id = $request->reader_id;
        $d->user_id = $request->uid;
        $d->content = $request->content;
        $d->save();

        $progress = ReaderProgress::firstOrNew([
            'reader_id' => $request->reader_id,
            'user_id'   => $request->uid
        ]);

        $progress->summaries += 1;
        $progress->save();

        return compact('d', 'progress');
    }

    public function saveLogs(Request $request)
    {
        $d = new ReaderLogs();
        $d->reader_id = $request->reader_id;
        $d->user_id = $request->uid;
        $d->title = $request->title;
        $d->review = $request->review;
        $d->learned = $request->learned;
        $d->recommendation = $request->recommendation;
        $d->vocabulary = $request->vocabulary;
        $d->like = $request->like;
        $d->recommend = $request->recommend;
        $d->save();

        $progress = ReaderProgress::firstOrNew([
            'reader_id' => $request->reader_id,
            'user_id'   => $request->uid
        ]);

        $progress->logs += 1;
        $progress->save();

        return compact('d', 'progress');
    }

    public function loadLogs(Request $request)
    {
        $logs = DB::table('reader_logs')
            ->join('hub_users', 'hub_users.id', 'reader_logs.user_id')
            ->where('reader_id', $request->reader_id)
            ->where('user_id', $request->uid)
            ->select('reader_logs.*', 'hub_users.name')
            ->get();

        return compact('logs');
    }

    public function saveVocabs(Request $request)
    {
        $d = new ReaderVocab();
        $d->reader_id = $request->reader_id;
        $d->user_id = $request->uid;
        $d->vocab = $request->vocab;
        $d->answer = $request->answer;
        $d->correct = $request->correct;
        $d->save();

        return compact('d');
    }

    public function reports(Request $request)
    {
        $course = Course::find($request->id);

        $result = [
            $course->id => $this->buildCourseData($course->id)
        ];

        return response()->json($result);
    }

    private function buildCourseData($courseId)
    {
        $courseName = DB::table('hub_course')->where('id', $courseId)->value('name');

        // Total Students
        $students_total = DB::table('course_students')
            ->where('cid', $courseId)
            ->distinct('std_id')
            ->count('std_id');

        // Active Students
        $active_students = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->distinct('reader_progress.user_id')
            ->count('reader_progress.user_id');

        // Books Completed
        $books_completed = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereNotNull('reader_progress.completed')
            ->where('reader_progress.completed', '>', 0)
            ->distinct('reader_progress.user_id')
            ->count('reader_progress.user_id');

        // After Reading %
        // $after_count = DB::table('reader_logs')
        //     ->join('course_students', 'reader_logs.user_id', '=', 'course_students.std_id')
        //     ->where('course_students.cid', $courseId)
        //     ->where(function ($q) {
        //         $q->whereNotNull('review')
        //             ->orWhereNotNull('learned')
        //             ->orWhereNotNull('recommendation');
        //     })
        //     ->distinct('reader_logs.user_id')
        //     ->count('reader_logs.user_id');

        $after_reading_rate = $students_total > 0
            ? round(($books_completed / $students_total) * 100) . '%'
            : '0%';

        // Students List
        $students = DB::table('course_students')
            ->join('hub_users', 'course_students.std_id', '=', 'hub_users.id')
            ->leftJoin('reader_progress', 'hub_users.id', '=', 'reader_progress.user_id')
            ->where('course_students.cid', $courseId)
            ->groupBy('hub_users.id', 'hub_users.name')
            ->select(
                'hub_users.id',
                'hub_users.name',
                'hub_users.profile',

                DB::raw('COUNT(DISTINCT reader_progress.reader_id) as books'),

                DB::raw('COUNT(DISTINCT CASE
                    WHEN reader_progress.summaries IS NOT NULL
                    AND reader_progress.summaries != ""
                    THEN reader_progress.reader_id
                END) as after_count'),

                DB::raw('COUNT(CASE
                    WHEN reader_progress.word_know > 0
                    THEN 1 END) as vocab_count'),

                DB::raw('COUNT(CASE
                    WHEN reader_progress.summaries IS NOT NULL
                    AND reader_progress.summaries != ""
                    THEN 1 END) as summary_count'),

                DB::raw('SUM(COALESCE(reader_progress.total_seconds, 0)) as reading_seconds')
            )
            ->get()
            ->map(function ($s) {

                $totalSeconds = (int) $s->reading_seconds;

                $hours = floor($totalSeconds / 3600);
                $mins = floor(($totalSeconds % 3600) / 60);

                $tags = [];

                // ✅ Vocabulary
                if ($s->vocab_count > 0) {
                    $tags[] = 'Vocabulary game';
                }

                // ✅ Reflection (logs)
                if ($s->after_count > 0) {
                    $tags[] = 'Reflection log';
                }

                // ✅ Summary
                if ($s->summary_count > 0) {
                    $tags[] = 'Summary writing';
                }

                // ✅ Pattern builder
                $parts = [];

                // Reading behavior
                if ($s->books >= 3) {
                    $parts[] = 'reads consistently';
                } elseif ($s->books > 0) {
                    $parts[] = 'reads occasionally';
                } else {
                    $parts[] = 'has limited reading activity';
                }

                // Vocabulary
                if ($s->vocab_count > 3) {
                    $parts[] = 'actively practices vocabulary';
                } elseif ($s->vocab_count > 0) {
                    $parts[] = 'engages with vocabulary tasks';
                }

                // Summary
                if ($s->summary_count > 2) {
                    $parts[] = 'writes detailed summaries';
                } elseif ($s->summary_count > 0) {
                    $parts[] = 'submits summaries';
                }

                // Reflection
                if ($s->after_count > 2) {
                    $parts[] = 'submits reflection logs regularly';
                } elseif ($s->after_count > 0) {
                    $parts[] = 'completes some reflection tasks';
                }

                // Build sentence
                $pattern = 'This student ' . implode(', ', $parts) . '.';

                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'books' => $s->books,

                    'after' => $s->books > 0
                        ? round(($s->after_count / $s->books) * 100) . '%'
                        : '0%',

                    'reading_minutes' => floor($totalSeconds / 60),
                    'read_time' => "{$hours}h {$mins}m",

                    'profile' => $s->profile,
                    'tags' => $tags ?? [],

                    // ✅ FINAL PATTERN
                    'pattern' => $pattern
                ];
            });



        // Total Reading Time
        $total_seconds = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->select(
                DB::raw('SUM(COALESCE(reader_progress.total_seconds, 0)) as total_seconds')
            )
            ->value('total_seconds');

        $total_seconds = (int) $total_seconds;

        $total_reading_minutes = floor($total_seconds / 60);
        $hours = floor($total_seconds / 3600);
        $minutes = floor(($total_seconds % 3600) / 60);

        $total_read_time = $hours > 0
            ? "{$hours}h {$minutes}m"
            : "{$minutes}m";

        // Books Data
        $books = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->join('readers', 'reader_progress.reader_id', '=', 'readers.id')
            ->where('course_students.cid', $courseId)
            ->groupBy('readers.id', 'readers.title')
            ->select(
                'readers.title',

                DB::raw('COUNT(DISTINCT reader_progress.user_id) as readers'),
                DB::raw('COUNT(*) as total_logs'),

                DB::raw('SUM(CASE WHEN reader_progress.completed = 1 THEN 1 ELSE 0 END) as completed_count'),

                DB::raw('SUM(CASE
                    WHEN reader_progress.summaries IS NOT NULL
                    AND reader_progress.summaries != ""
                    THEN 1 ELSE 0
                        END) as after_count'),

                // ✅ NEW: reading time in minutes
                DB::raw('SUM(COALESCE(reader_progress.total_seconds, 0)) as reading_seconds')
            )
            ->get()
            ->map(function ($b) {

                $totalSeconds = (int) $b->reading_seconds;

                $hours = floor($totalSeconds / 3600);
                $mins = floor(($totalSeconds % 3600) / 60);

                return [
                    'title' => $b->title,
                    'readers' => $b->readers,

                    // ✅ formatted time
                    'time' => "{$hours}h {$mins}m",

                    'completion' => $b->total_logs > 0
                        ? round(($b->completed_count / $b->total_logs) * 100) . '%'
                        : '0%',

                    'after' => $b->total_logs > 0
                        ? round(($b->after_count / $b->total_logs) * 100) . '%'
                        : '0%',
                ];
            });




        $audio_use = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereNotNull('reader_progress.audio_use')
            ->where('reader_progress.audio_use', '>', 0)
            ->distinct('reader_progress.user_id')
            ->count('reader_progress.user_id');


        $glossary_clicks = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereNotNull('reader_progress.glossary_clicks')
            ->where('reader_progress.glossary_clicks', '>', 0)
            ->distinct('reader_progress.user_id')
            ->count('reader_progress.user_id');


        $vocabulary_game = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereNotNull('reader_progress.word_know')
            ->where('reader_progress.word_know', '>', 0)
            ->distinct('reader_progress.user_id')
            ->count('reader_progress.user_id');

        $summary_writing = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereNotNull('reader_progress.summaries')
            ->where('reader_progress.summaries', '>', 0)
            ->distinct('reader_progress.user_id')
            ->count('reader_progress.user_id');

        $reflection_log = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereNotNull('reader_progress.logs')
            ->where('reader_progress.logs', '>', 0)
            ->distinct('reader_progress.user_id')
            ->count('reader_progress.user_id');

        $audio_percentage = $students_total > 0
            ? round(($audio_use / $students_total) * 100)
            : 0;
        $glossary_percentage = $students_total > 0
            ? round(($glossary_clicks / $students_total) * 100)
            : 0;
        $vocabulary_percentage = $students_total > 0
            ? round(($vocabulary_game / $students_total) * 100)
            : 0;
        $summary_percentage = $students_total > 0
            ? round(($summary_writing / $students_total) * 100)
            : 0;
        $logs_percentage = $students_total > 0
            ? round(($reflection_log / $students_total) * 100)
            : 0;


        $data = $this->after_reading_data($courseId, $students_total, $summary_percentage, $logs_percentage);
        $course_insights_data = $this->course_insights_data($active_students, $total_reading_minutes, $data['summary_pct'], $data['quality']);

        //delta data
        $now = Carbon::now();
        $current_start = $now->copy()->subDays(7);
        $previous_start = $now->copy()->subDays(14);
        $previous_end = $now->copy()->subDays(7);

        $current_seconds = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereBetween('reader_progress.created_at', [$current_start, $now])
            ->selectRaw('SUM(COALESCE(reader_progress.total_seconds, 0)) as total')
            ->value('total') ?? 0;

        $current_seconds = (int) $current_seconds;

        $previous_seconds = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereBetween('reader_progress.created_at', [$previous_start, $previous_end])
            ->selectRaw('SUM(COALESCE(reader_progress.total_seconds, 0)) as total')
            ->value('total') ?? 0;

        $previous_seconds = (int) $previous_seconds;

        $current_books = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereBetween('reader_progress.created_at', [$current_start, $now])
            ->where('reader_progress.completed', '>', 0)
            ->distinct('reader_progress.user_id')
            ->count('reader_progress.user_id');

        $previous_books = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereBetween('reader_progress.created_at', [$previous_start, $previous_end])
            ->where('reader_progress.completed', '>', 0)
            ->distinct('reader_progress.user_id')
            ->count('reader_progress.user_id');

        $current_active = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereBetween('reader_progress.created_at', [$current_start, $now])
            ->distinct('reader_progress.user_id')
            ->count('reader_progress.user_id');

        $previous_active = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereBetween('reader_progress.created_at', [$previous_start, $previous_end])
            ->distinct('reader_progress.user_id')
            ->count('reader_progress.user_id');

        $current_after = $students_total > 0
            ? round(($current_books / $students_total) * 100)
            : 0;

        $previous_after = $students_total > 0
            ? round(($previous_books / $students_total) * 100)
            : 0;

        $deltas = [
            'read_time' => $this->calcDelta($current_seconds, $previous_seconds),
            'books'     => $this->calcDelta($current_books, $previous_books),
            'after'     => $this->calcDelta($current_after, $previous_after),
            'active'    => $this->calcDelta($current_active, $previous_active),
        ];

        $weekly = DB::table('reader_progress')
            ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->whereBetween('reader_progress.created_at', [
                Carbon::now()->subDays(6)->startOfDay(),
                Carbon::now()->endOfDay()
            ])
            ->selectRaw('
        DATE(reader_progress.created_at) as day,
        SUM(COALESCE(reader_progress.total_seconds, 0)) as total_seconds
    ')
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total_seconds', 'day')
            ->toArray();

        $final_weekly = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');

            $seconds = isset($weekly[$date]) ? (int) $weekly[$date] : 0;

            $minutes = floor($seconds / 60);

            $final_weekly[] = $minutes;
        }

        // Final Format (MATCH YOUR JSON 🔥)
        return [
            'name' => $courseName ?? 'Course',
            'summary' => 'Auto generated from database',

            'students_total' => $students_total,
            'active_students' => $active_students,
            'total_read_time' => $total_read_time,
            'books_completed' => $books_completed,
            'after_reading_rate' => $after_reading_rate,

            'deltas' => $deltas,

            'weekly' => $final_weekly,

            'course_insights' => $course_insights_data['course_insights'],
            'activities' => [
                [
                    'label' => 'Audio use',
                    'value' => $audio_percentage
                ],
                [
                    'label' => 'Glossary clicks',
                    'value' => $glossary_percentage
                ],
                [
                    'label' => 'Vocabulary game',
                    'value' => $vocabulary_percentage
                ],
                [
                    'label' => 'Summary writing',
                    'value' => $summary_percentage
                ],
                [
                    'label' => 'Reflection log',
                    'value' => $logs_percentage
                ]
            ],
            'after_actions' => $data['after_actions'],

            'books' => $books,
            'students' => $students,

            'after_reading' => [
                'breakdown' => $data['breakdown'],
                'insights' => $data['insights'],
                'vocab' => $data['vocab'],
                'summary' => $data['summary'],
                'reflection' => $data['logs']
            ]
        ];
    }

    function calcDelta($current, $previous, $isPercent = false)
    {
        if ($previous == 0) return '-';

        $change = round((($current - $previous) / $previous) * 100);

        if ($change > 0) return "↑ {$change}%";
        if ($change < 0) return "↓ " . abs($change) . "%";

        return "0%";
    }

    public function after_reading_data($courseId, $students_total, $summary_percentage, $logs_percentage)
    {
        // breakdown
        $data = DB::table('course_students as cs')
            ->leftJoin('reader_progress as rp', 'cs.std_id', '=', 'rp.user_id')
            ->leftJoin('reader_logs as rl', 'cs.std_id', '=', 'rl.user_id')
            ->leftJoin('reader_vocabs as rv', 'cs.std_id', '=', 'rv.user_id')
            ->leftJoin('reader_summaries as rs', 'cs.std_id', '=', 'rs.user_id')
            ->where('cs.cid', $courseId)
            ->selectRaw('
                COUNT(DISTINCT cs.std_id) as total_students,

                COUNT(DISTINCT CASE
                WHEN rp.user_id IS NOT NULL
                OR rl.user_id IS NOT NULL
                OR rv.user_id IS NOT NULL
                OR rs.user_id IS NOT NULL
                THEN cs.std_id END) as started_users,

                COUNT(DISTINCT CASE
                WHEN rv.correct = 1
                THEN cs.std_id END) as vocab_users,

                COUNT(DISTINCT CASE
                WHEN rs.content IS NOT NULL AND rs.content != ""
                THEN cs.std_id END) as summary_users,

                COUNT(DISTINCT CASE
                WHEN rl.review IS NOT NULL
                OR rl.learned IS NOT NULL
                OR rl.recommendation IS NOT NULL
                THEN cs.std_id END) as log_users,

                -- ✅ NEW: progress users
                COUNT(DISTINCT CASE
                WHEN rp.user_id IS NOT NULL
                THEN cs.std_id END) as progress_users
                ')
            ->first();

        $total = $students_total ?: 1;

        $started_pct = round(($data->started_users / $total) * 100);
        $vocab_pct   = round(($data->vocab_users / $total) * 100);
        $summary_pct = round(($data->summary_users / $total) * 100);
        $log_pct     = round(($data->log_users / $total) * 100);

        // temporary (until tracking added)
        $progress_pct = round(($data->progress_users / $total) * 100);

        $breakdown = [
            [
                'label' => 'Started any activity',
                'value' => $started_pct
            ],
            [
                'label' => 'Finished vocab game',
                'value' => $vocab_pct
            ],
            [
                'label' => 'Submitted summary',
                'value' => $summary_pct
            ],
            [
                'label' => 'Saved reflection log',
                'value' => $log_pct
            ],
            [
                'label' => 'Viewed progress page',
                'value' => $progress_pct // mock or future data
            ]
        ];


        // insights
        if ($vocab_pct >= $summary_pct && $vocab_pct >= $log_pct) {
            $insight1 = [
                'title' => 'Vocabulary first',
                'text' => 'Students usually begin with the vocabulary game before any other follow-up task.'
            ];
        } else {
            $insight1 = [
                'title' => 'Balanced start',
                'text' => 'Students engage with multiple activities early, not just vocabulary.'
            ];
        }
        $activities = [
            'vocab' => $vocab_pct,
            'summary' => $summary_pct,
            'logs' => $log_pct
        ];

        $lowest_key = array_keys($activities, min($activities))[0];

        if ($lowest_key === 'summary') {
            $insight2 = [
                'title' => 'Writing gap',
                'text' => 'Summary writing has the lowest completion, so it may need more scaffolding.'
            ];
        } elseif ($lowest_key === 'logs') {
            $insight2 = [
                'title' => 'Reflection gap',
                'text' => 'Reflection logs are less frequent, suggesting students may need guidance to reflect.'
            ];
        } else {
            $insight2 = [
                'title' => 'Strong engagement',
                'text' => 'Students are engaging well across most activities.'
            ];
        }

        if ($log_pct >= 70) {
            $insight3 = [
                'title' => 'Reflection strength',
                'text' => 'Reflection logs show strong engagement and thoughtful responses from students.'
            ];
        } else {
            $insight3 = [
                'title' => 'Reflection opportunity',
                'text' => 'Reflection logs could be improved with prompts or structured guidance.'
            ];
        }

        $insights = [
            $insight1,
            $insight2,
            $insight3
        ];

        // after_reading / vocab
        $total_attempts = DB::table('reader_vocabs')
            ->join('course_students', 'reader_vocabs.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->count();

        $total_correct = DB::table('reader_vocabs')
            ->join('course_students', 'reader_vocabs.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->where('reader_vocabs.correct', 1)
            ->count();

        $avg_score = $total_attempts > 0
            ? round(($total_correct / $total_attempts) * 8, 1)
            : 0;

        $avg_score_text = "{$avg_score} / 8";

        $most_missed = DB::table('reader_vocabs')
            ->join('course_students', 'reader_vocabs.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->where('reader_vocabs.correct', 0)
            ->groupBy('reader_vocabs.vocab')
            ->select('reader_vocabs.vocab', DB::raw('COUNT(*) as wrong_count'))
            ->orderByDesc('wrong_count')
            ->value('reader_vocabs.vocab');

        $most_missed = $most_missed ?? 'N/A';

        $wrong_attempts = DB::table('reader_vocabs')
            ->join('course_students', 'reader_vocabs.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->where('reader_vocabs.correct', 0)
            ->count();

        $hint_use = $total_attempts > 0
            ? round(($wrong_attempts / $total_attempts) * 100) . '%'
            : '0%';

        $vocab = [
            "Average score: {$avg_score_text}",
            "Most missed item: {$most_missed}",
            "Hint use: {$hint_use}"
        ];


        // after_reading / summary
        $avg_words = DB::table('reader_summaries')
            ->join('course_students', 'reader_summaries.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->pluck('reader_summaries.content')
            ->filter()
            ->map(fn($text) => str_word_count($text))
            ->avg();



        $avg_words = round($avg_words ?? 0);

        // $strongest_class = DB::table('reader_progress')
        //     ->join('course_students', 'reader_progress.user_id', '=', 'course_students.std_id')
        //     ->join('hub_users', 'reader_progress.user_id', '=', 'hub_users.id')
        //     ->where('course_students.cid', $courseId)
        //     ->whereNotNull('reader_progress.summaries')
        //     ->where('reader_progress.summaries', '!=', '')
        //     ->groupBy('hub_users.section') // change if column different
        //     ->select('hub_users.section', DB::raw('COUNT(*) as total'))
        //     ->orderByDesc('total')
        //     ->value('hub_users.section');

        $strongest_class = 'N/A';
        $summary = [
            "Completion: {$summary_percentage}%",
            "Average length: {$avg_words} words",
            "Strongest class: {$strongest_class}"
        ];

        // after_reading / logs
        $quality_score = DB::table('reader_logs')
            ->join('course_students', 'reader_logs.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->selectRaw('AVG(
                        (CASE WHEN review IS NOT NULL AND review != "" THEN 1 ELSE 0 END) +
                        (CASE WHEN learned IS NOT NULL AND learned != "" THEN 1 ELSE 0 END) +
                        (CASE WHEN recommendation IS NOT NULL AND recommendation != "" THEN 1 ELSE 0 END) +
                        (CASE WHEN vocabulary IS NOT NULL AND vocabulary != "" THEN 1 ELSE 0 END)
                    ) as avg_score')
            ->value('avg_score');

        if ($quality_score >= 3) {
            $quality = 'Very good';
        } elseif ($quality_score >= 2) {
            $quality = 'Good';
        } elseif ($quality_score >= 1) {
            $quality = 'Average';
        } else {
            $quality = 'Low';
        }

        $peer_users = DB::table('reader_logs')
            ->join('course_students', 'reader_logs.user_id', '=', 'course_students.std_id')
            ->where('course_students.cid', $courseId)
            ->where(function ($q) {
                $q->where('reader_logs.like', '>', 0)
                    ->orWhere('reader_logs.recommend', '>', 0);
            })
            ->distinct('reader_logs.user_id')
            ->count('reader_logs.user_id');

        $peer_reading = $students_total > 0
            ? round(($peer_users / $students_total) * 100) . '%'
            : '0%';

        $logs = [
            "Completion: {$logs_percentage}%",
            "Average quality: {$quality}",
            "Peer reading of logs: {$peer_reading}"
        ];


        $after_actions = [
            [
                'title' => 'Vocabulary game',
                'pct' => $vocab_pct . '%',
                'tone' => 'teal'
            ],
            [
                'title' => 'Reflection log',
                'pct' => $log_pct . '%',
                'tone' => 'purple'
            ],
            [
                'title' => 'Summary writing',
                'pct' => $summary_pct . '%',
                'tone' => 'orange'
            ],
            [
                'title' => 'Progress review',
                'pct' => $progress_pct . '%',
                'tone' => 'coral'
            ]
        ];

        return compact('breakdown', 'insights', 'vocab', 'summary', 'logs', 'after_actions', 'summary_pct', 'quality');
    }

    public function course_insights_data($active_students, $total_reading_minutes, $summary_pct, $quality_score)
    {
        $avg_time_per_student = $active_students > 0
            ? round($total_reading_minutes / $active_students)
            : 0;

        if ($avg_time_per_student >= 60) {
            $insight1 = [
                'title' => 'Longer reading time',
                'text' => 'Students spend more time per book and engage more deeply with the content.'
            ];
        } else {
            $insight1 = [
                'title' => 'Short reading sessions',
                'text' => 'Students tend to read in shorter sessions, suggesting lighter engagement per book.'
            ];
        }

        if ($summary_pct >= 70) {
            $insight2 = [
                'title' => 'Better writing response',
                'text' => 'Summary completion is strong, showing consistent writing engagement across students.'
            ];
        } else {
            $insight2 = [
                'title' => 'Writing improvement needed',
                'text' => 'Summary completion is relatively low, indicating a need for more writing support.'
            ];
        }

        if ($quality_score >= 3) {
            $insight3 = [
                'title' => 'Reflection depth',
                'text' => 'Logs show deeper thinking, including interpretation and comparison beyond basic description.'
            ];
        } elseif ($quality_score >= 2) {
            $insight3 = [
                'title' => 'Moderate reflection',
                'text' => 'Students provide some reflection, but responses are mostly descriptive.'
            ];
        } else {
            $insight3 = [
                'title' => 'Surface-level reflection',
                'text' => 'Logs are mostly basic and lack deeper interpretation or analysis.'
            ];
        }

        $course_insights = [
            $insight1,
            $insight2,
            $insight3
        ];

        return compact('course_insights');
    }

    public function imageApitest2(Request $request)
    {
        return $this->imageApitest($request->q, 1);
    }
    public function imageApitest($qq, $page)
    {
        $q = urlencode($qq); // safe query

        // $url = "https://pixabay.com/api/?key=6139446-346b9ad4b0ae03d2f4ec2b0b5&q={$q}&per_page=20";

        // $ch = curl_init();

        // curl_setopt_array($ch, [
        //     CURLOPT_URL => $url,
        //     CURLOPT_RETURNTRANSFER => true,
        //     CURLOPT_TIMEOUT => 30,
        //     CURLOPT_FOLLOWLOCATION => true,
        // ]);

        // $response = curl_exec($ch);

        // // Error handling
        // if (curl_errno($ch)) {
        //     return response()->json([
        //         'error' => curl_error($ch)
        //     ], 500);
        // }

        // curl_close($ch);

        // // Decode JSON
        // $idata = json_decode($response, true);

        // // Safe access
        // $mediumImage = $idata['hits'][0]['webformatURL'] ?? null;

        $apiKey = "563492ad6f9170000100000196388ef43731452bacd9bad8b8af977c";

        $url = "https://api.pexels.com/v1/search?query={$q}&per_page=20&page={$page}";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: $apiKey"
        ]);


        $response = curl_exec($ch);
        curl_close($ch);
        $idata = json_decode($response, true);
        $mediumImage = $idata['photos'][0]['src']['large'] ?? null;

        // return response()->json([
        //     'success' => true,
        //     'total' => $idata['totalHits'] ?? 0,
        //     'image' => $mediumImage,
        //     'data' => $idata['hits'] ?? []
        // ]);
        return compact('mediumImage', 'idata');
    }
}
