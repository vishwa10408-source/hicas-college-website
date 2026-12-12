{{-- One enquiry in full (M4). All text is escaped with {{ }}; line breaks kept with CSS (pre-wrap). --}}
@extends('layouts.admin')

@php
    $replySubject = 'Re: '.$enquiry->subject;
    $tel = $enquiry->phone ? preg_replace('/[^+\d]/', '', $enquiry->phone) : null;
@endphp

@section('title', 'Enquiry: '.\Illuminate\Support\Str::limit($enquiry->subject, 60))

@section('actions')
  <a class="adm-btn adm-btn--ghost" href="{{ route('admin.enquiries.index') }}"><x-icon name="arrow-left" size="18" /> Enquiries</a>
  <a class="adm-btn adm-btn--primary" href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode($replySubject) }}"><x-icon name="mail" size="18" /> Reply by email</a>
@endsection

@section('content')
  <section class="adm-card">
    <dl class="adm-details">
      <div><dt>Status</dt><dd><span class="adm-badge">Read</span> <span class="adm-muted">opened {{ $enquiry->read_at->timezone(config('app.display_timezone'))->format('j F Y, g:i A') }}</span></dd></div>
      <div><dt>Received</dt><dd>{{ $enquiry->created_at->timezone(config('app.display_timezone'))->format('l, j F Y, g:i A') }} <span class="adm-muted">({{ $enquiry->created_at->diffForHumans() }})</span></dd></div>
      <div><dt>Name</dt><dd>{{ $enquiry->name }}</dd></div>
      <div><dt>Email</dt><dd><a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode($replySubject) }}">{{ $enquiry->email }}</a></dd></div>
      <div><dt>Phone</dt><dd>@if ($tel)<a href="tel:{{ $tel }}">{{ $enquiry->phone }}</a>@else<span class="adm-muted">(not given)</span>@endif</dd></div>
      <div><dt>Subject</dt><dd>{{ $enquiry->subject }}</dd></div>
      <div><dt>Message</dt><dd><div class="adm-inbox__message">{{ $enquiry->message }}</div></dd></div>
      <div><dt>Sent from</dt><dd><span class="adm-muted">IP address {{ $enquiry->ip_address ?? 'unknown' }}</span></dd></div>
    </dl>
  </section>

  <section class="adm-card adm-danger-zone">
    <div class="adm-table__actions">
      <form method="POST" action="{{ route('admin.enquiries.unread', $enquiry) }}">
        @csrf
        @method('PATCH')
        <button type="submit" class="adm-btn adm-btn--ghost"><x-icon name="mail" size="18" /> Mark as unread</button>
      </form>
      <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}"
            data-confirm="Delete the enquiry from {{ $enquiry->name }} (&quot;{{ \Illuminate\Support\Str::limit($enquiry->subject, 50) }}&quot;)? This cannot be undone.">
        @csrf
        @method('DELETE')
        <button type="submit" class="adm-btn adm-btn--danger"><x-icon name="trash" size="18" /> Delete enquiry</button>
      </form>
    </div>
  </section>
@endsection
