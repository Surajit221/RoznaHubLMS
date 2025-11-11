<style>
    .student-name span img {
        height: 56px;
        width: 56px;
        border-radius: 50%;
    }
</style>
<div class="student-table-row student-table-head">
    <div class="student-table-columns">name</div>
    <div class="student-table-columns " id="t-email">email</div>
    <div class="student-table-columns">send invite </div>
    <div class="student-table-columns">edit / delete</div>
</div>
@foreach ($students_data as $value)
    <div class="student-table-row t-hover">
        <div class="student-table-columns student-name">
            <span><img src="{{ \App\Helpers\MyHelper::getProfile($value->profile, $value->gender) }}" alt=""></span>
            <span>{{ $value->name }}</span>
        </div>
        <div class="student-table-columns">{{ $value->email }}</div>
        <div class="student-table-columns student-invite-sent" data-id="{{ $value->id }}">
            {{-- <button><img src="{{ URL::asset('assets/images/student-page/thik-mark.svg') }}" alt=""> Sent </button> --}}
            <div class="student-table-columns student-invite">
                <button id="invite-{{ $value->id }}"> Invite </button>
            </div>
            {{-- <div style="display: flex;">
                <div class="student-table-columns student-invite">
                    <button id="invite-{{ $value->id }}"> Invite </button>
                </div>
                &nbsp;&nbsp;&nbsp;
                <div class="">
                    <select class="assignment-list-search quizz-search-input courses" id="courses_{{ $value->id }}">
                        <option value="">--select--</option>
                        @foreach ($courses as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div> --}}
        </div>
        <div class="student-table-columns delete-or-edit">
            <button onclick="edit_student('{{ $value->id }}', '{{ $value->name }}', '{{ $value->email }}')"><img
                    src="{{ URL::asset('assets/images/student-page/circle-edit-icon.svg') }}" alt=""></button>
            <button class="delete-it" onclick="delete_row({{ $value->id }})"><img
                    src="{{ URL::asset('assets/images/student-page/circle-close-icon.svg') }}" alt=""></button>
        </div>
    </div>
@endforeach
<!-- showing page number area start -->
{{-- <div class="showing-page-section">
    <div class="showing-page-left-side">
        <span>Showing</span>
        <button>10 <img src="{{ URL::asset('assets/images/create-cource/arrow-down.svg') }}" alt=""></button>
        <span>of {{ $students_data->total() }}</span>
    </div>
    <div class="showing-page-right-side">
        {{ $students_data->links() }}
        <!-- <span>First</span>
        <span>1</span>
        <span>2</span>
        <span>3</span>
        <span>4</span>
        <span>Last</span> -->
    </div>
</div> --}}
<!-- showing page number area end -->
