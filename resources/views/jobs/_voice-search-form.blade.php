<form id="{{ $formId }}" method="POST" action="{{ route($applicant ? 'applicant.jobs.voice-search' : 'jobs.voice-search') }}" hidden>
    @csrf
    <input type="hidden" name="job_search_phrase">
    @if ($scope)
        <input type="hidden" name="scope" value="{{ $scope }}">
    @endif
</form>
