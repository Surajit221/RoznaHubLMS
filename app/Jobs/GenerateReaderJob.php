<?php

namespace App\Jobs;

use App\Http\Controllers\ReaderController;
use App\Models\Reader;
use App\Models\ReaderPage;
use App\Models\ReaderVocabulary;
use App\Models\Resource;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateReaderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $tries = 3;          // retry 3 times
    public $timeout = 300;      // 5 minutes
    public $backoff = 60;       // wait 60 sec before retry
    public $id, $level, $title;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($id, $level, $title)
    {
        $this->id = $id;
        $this->level = $level;
        $this->title = $title;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $rand = rand(1, 3);
            $img = $this->imageApitest($this->title, $rand);
            $idata = $img['idata'];
            //return $idata[2]['webformatURL'];
            set_time_limit(300);

            $title = $this->title;
            $level = $this->level;
            $ttt = "";
            $icon = $idata['photos'][0]['src']['large'];

            $rr = Resource::find($this->id);
            if ($rr != null) {
                $rr->job_status = "processing";
                $rr->progress = 5;
                $rr->update();
            }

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

                if ($rr != null) {
                    $rr->progress += 5;
                    $rr->update();
                }
            }

            $perPageLimit = $this->getPerPageWordLimit($level);
            if ($rr != null) {
                $rr->progress += 5;
                $rr->update();
            }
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

                if ($rr != null && $rr->progress < 91) {
                    $rr->progress += 10;
                    $rr->update();
                }
            }
            $rr = Resource::find($this->id);
            if ($rr != null) {
                $rr->content = $ttt;
                $rr->cover = $icon;
                $rr->path = $reader->id;
                $rr->job_status = "completed";
                $rr->progress = 100;
                $rr->update();
            }
            return response()->json(['message' => 'Reader Generated', 'id' => $reader->id]);
        } catch (\Exception $e) {

            Log::error('Job Error', [
                'error' => $e->getMessage()
            ]);

            throw $e; // VERY IMPORTANT (so retry works)
        }
    }

    public function failed(\Throwable $exception)
    {
        $reader = \App\Models\Reader::find($this->id);

        if ($reader) {
            $reader->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage()
            ]);
        }

        Log::error('Reader Job Failed', [
            'id' => $this->id,
            'error' => $exception->getMessage()
        ]);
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

    private function extractText($response)
    {
        foreach ($response['output'] as $item) {
            if ($item['type'] === 'message') {
                return $item['content'][0]['text'] ?? '';
            }
        }
        return '';
    }

    private function imageApitest($qq, $page = 1)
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
}
