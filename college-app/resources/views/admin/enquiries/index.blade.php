{{-- Inbox: enquiries from the Contact page (M4). Search, status and period filters, 20 per page. --}}
@extends('layouts.admin')

@php
    use App\Http\Controllers\Admin\EnquiryController;
    use Illuminate\Support\Str;

    $filtered = $search !== '' || $status || $period;
@endphp

@section('title', 'Enquiries')

@section('content')
  <p class="adm-lede">
    Messages sent with the enquiry form on the <a href="{{ route('contact') }}#enquiry" target="_blank" rel="noopener">Contact page</a>, newest first.
    {{ $total }} {{ Str::plural('enquiry', $total) }}, <strong>{{ $unread }} unread</strong>. Opening an enquiry marks it as read.
  </p>

  <form method="GET" action="{{ route('admin.enquiries.index') }}" class="adm-toolbar" role="search">
    <div class="adm-field">
      <label for="q" class="adm-sr">Search enquiries</label>
      <input id="q" type="search" name="q" value="{{ $search }}" maxlength="100" placeholder="Search name, email, phone, subject or message">
    </div>
    <div class="adm-field adm-toolbar__filter">
      <label for="filter-status" class="adm-sr">Status</label>
      <select id="filter-status" name="status">
        <option value="">All: read and unread</option>
        @foreach (EnquiryController::STATUSES as $value => $label)
          <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <div class="adm-field adm-toolbar__filter">
      <label for="filter-period" class="adm-sr">Received</label>
      <select id="filter-period" name="period">
        <option value="">Any time</option>
        @foreach (EnquiryController::PERIODS as $value => [$label])
          <option value="{{ $value }}" @selected($period === (string) $value)>{{ $label }}</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="adm-btn adm-btn--ghost"><x-icon name="search" size="18" /> Search</button>
    @if ($filtered)
      <a class="adm-btn adm-btn--ghost" href="{{ route('admin.enquiries.index') }}"><x-icon name="x" size="18" /> Clear</a>
    @endif
  </form>

  <div class="adm-table-wrap">
    @if ($enquiries->isEmpty())
      <p class="adm-empty">
        @if ($filtered)
          No enquiries match your search.
        @else
          No enquiries yet. They appear here as soon as someone sends the form on the Contact page.
        @endif
      </p>
    @else
      <table class="adm-table adm-inbox">
        <thead>
          <tr>
            <th scope="col">Status</th>
            <th scope="col">From</th>
            <th scope="col">Subject</th>
            <th scope="col">Received</th>
            <th scope="col"><span class="adm-sr">Actions</span></th>
          </tr>
        </thead>
        <tbody>
          @foreach ($enquiries as $enquiry)
            <tr @class(['is-unread' => ! $enquiry->isRead()])>
              <td>
                @if ($enquiry->isRead())
                  <span class="adm-badge">Read</span>
                @else
                  <span class="adm-badge adm-badge--new">Unread</span>
                @endif
              </td>
              <td>
                <span class="adm-inbox__name">{{ $enquiry->name }}</span>
                <span class="adm-inbox__email">{{ $enquiry->email }}</span>
              </td>
              <td>
                <a class="adm-table__title" href="{{ route('admin.enquiries.show', $enquiry) }}">{{ Str::limit($enquiry->subject, 70) }}</a>
                <span class="adm-inbox__preview">{{ Str::limit(preg_replace('/\s+/u', ' ', $enquiry->message), 90) }}</span>
              </td>
              <td><span class="adm-nowrap" title="{{ $enquiry->created_at->timezone(config('app.display_timezone'))->format('j F Y, g:i A') }}">{{ $enquiry->created_at->timezone(config('app.display_timezone'))->format('j M Y') }}<br><span class="adm-muted">{{ $enquiry->created_at->timezone(config('app.display_timezone'))->format('g:i A') }}</span></span></td>
              <td>
                <div class="adm-table__actions">
                  <a class="adm-btn adm-btn--ghost adm-btn--sm" href="{{ route('admin.enquiries.show', $enquiry) }}" aria-label="View the enquiry from {{ $enquiry->name }}"><x-icon name="eye" size="16" /> View</a>
                  <form method="POST" action="{{ route($enquiry->isRead() ? 'admin.enquiries.unread' : 'admin.enquiries.read', $enquiry) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="adm-btn adm-btn--ghost adm-btn--sm" aria-label="Mark the enquiry from {{ $enquiry->name }} as {{ $enquiry->isRead() ? 'unread' : 'read' }}">
                      <x-icon :name="$enquiry->isRead() ? 'mail' : 'check'" size="16" /> {{ $enquiry->isRead() ? 'Mark unread' : 'Mark read' }}
                    </button>
                  </form>
                  <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}"
                        data-confirm="Delete the enquiry from {{ $enquiry->name }} (&quot;{{ Str::limit($enquiry->subject, 50) }}&quot;)? This cannot be undone.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm" aria-label="Delete the enquiry from {{ $enquiry->name }}"><x-icon name="trash" size="16" /> Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>

  @if ($enquiries->total() > 0)
    <div class="adm-pager">
      <span>Showing {{ $enquiries->firstItem() }}–{{ $enquiries->lastItem() }} of {{ $enquiries->total() }}</span>
      @if ($enquiries->hasPages())
        <div class="adm-pager__links">
          @if ($enquiries->previousPageUrl())<a class="adm-btn adm-btn--ghost adm-btn--sm" href="{{ $enquiries->previousPageUrl() }}"><x-icon name="chevron-left" size="16" /> Previous</a>@endif
          <span class="adm-muted">Page {{ $enquiries->currentPage() }} of {{ $enquiries->lastPage() }}</span>
          @if ($enquiries->nextPageUrl())<a class="adm-btn adm-btn--ghost adm-btn--sm" href="{{ $enquiries->nextPageUrl() }}">Next <x-icon name="chevron-right" size="16" /></a>@endif
        </div>
      @endif
    </div>
  @endif
@endsection
