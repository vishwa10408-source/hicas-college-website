{{--
    Head of the Department card, shared by the About and Faculty pages.
    Reads config/department.php ('hod'). Details that are not filled in are left out;
    the HOD's own message replaces the role description as soon as it is added.

    Usage:   @include('partials.hod-card')
             @include('partials.hod-card', ['action' => ['href' => route('faculty'), 'text' => 'Meet the faculty']])
--}}
@php
    $dept = config('department');
    $hod = $dept['hod'];
    $action ??= ['href' => route('contact'), 'text' => 'Contact the department'];
@endphp
<article class="hod">
  <div class="person__photo">
    @if ($hod['photo'])
      @php [$photoW, $photoH] = @getimagesize(public_path($hod['photo'])) ?: [null, null]; @endphp
      <img src="{{ asset($hod['photo']) }}" alt="{{ $hod['name'] ?? $hod['designation'] }}" @if ($photoW) width="{{ $photoW }}" height="{{ $photoH }}" @endif decoding="async">
    @else
      <x-icon name="user" size="56" />
    @endif
  </div>
  <div class="hod__body">
    @if (filled($hod['name']))
      <p class="person__name">{{ $hod['name'] }}</p>
    @endif
    <p class="hod__role">{{ $hod['designation'] }}</p>
    <p class="hod__dept">{{ $dept['name'] }} &middot; {{ $dept['college'] }}</p>
    @if (filled($hod['message']))
      <blockquote class="hod__quote"><x-icon name="quote" size="26" /><p>{{ $hod['message'] }}</p></blockquote>
    @else
      <p class="hod__text">The Head of the Department leads the department's undergraduate and postgraduate programmes, its faculty team and student activities such as the {{ config('spyder.name') }} national-level technical symposium.</p>
    @endif
    <x-facts class="details--spaced" :items="[
        'Qualification' => $hod['qualification'],
        'Email' => ['text' => $hod['email'], 'href' => 'mailto:'.$hod['email']],
    ]" />
    <p class="hod__actions">
      <a class="btn btn--primary btn--sm" href="{{ $action['href'] }}">{{ $action['text'] }} <x-icon name="arrow-right" size="16" /></a>
      @if (! empty($hod['profile']))
        @php preg_match('~/profile/(\d+)~', $hod['profile'], $hodId); @endphp
        {{-- on the Faculty page, faculty.js opens the research panel instead (elsewhere: the Vidwan page) --}}
        <a class="btn btn--ghost btn--sm" href="{{ $hod['profile'] }}" target="_blank" rel="noopener" @isset($hodId[1]) data-rp-open="rp-{{ $hodId[1] }}" @endisset>Research profile <x-icon name="arrow-up-right" size="16" /></a>
      @endif
    </p>
  </div>
</article>
