{{--
    Research profile panel for one staff member (Faculty page): a <dialog> filled from
    config/faculty_research.php (Vidwan, INFLIBNET). Opened by the "Research profile" link on the
    card (js/faculty.js); without JavaScript that link simply opens the Vidwan page.

    Usage: @include('partials.research-profile', ['person' => $member, 'vidwanId' => 185919])
           $person: name / designation / photo from config/department.php (official college page)
--}}
@php
    $r = config('faculty_research.profiles.'.$vidwanId);
    $checked = \Illuminate\Support\Carbon::parse(config('faculty_research.checked'))->format('j M Y');
    $dept = config('department');
    // labels: Page text & banners > Faculty > Research panel
    $panel = \App\Support\PageContent::for('faculty', ['research_checked' => $checked]);
@endphp
<dialog class="rp" id="rp-{{ $vidwanId }}" aria-labelledby="rp-{{ $vidwanId }}-title">
  <div class="rp__head">
    @if (! empty($person['photo']))
      <img class="rp__photo" src="{{ asset($person['photo']) }}" alt="" width="72" height="72" loading="lazy">
    @endif
    <div>
      <p class="rp__eyebrow">{{ $panel->t('research_panel.eyebrow') }}</p>
      <h2 class="rp__name" id="rp-{{ $vidwanId }}-title">{{ $person['name'] }}</h2>
      <p class="rp__role">{{ $person['designation'] }} &middot; {{ $dept['name'] }}</p>
    </div>
    <button type="button" class="rp__close" data-rp-close aria-label="Close"><x-icon name="x" size="20" /></button>
  </div>

  <dl class="rp__facts">
    <div><dt>{{ $panel->t('research_panel.vidwan_id_label') }}</dt><dd>{{ $vidwanId }}</dd></div>
    <div><dt>{{ $panel->t('research_panel.listed_as_label') }}</dt><dd>{{ $r['name'] }}, {{ $r['designation'] }}</dd></div>
    <div><dt>{{ $panel->t('research_panel.department_label') }}</dt><dd>{{ $r['department'] }}, {{ $r['institution'] }}</dd></div>
    @if ($r['experience'])
      <div><dt>{{ $panel->t('research_panel.experience_label') }}</dt><dd>{{ $r['experience'] }}</dd></div>
    @endif
    <div><dt>{{ $panel->t('research_panel.publications_label') }}</dt><dd>{{ $r['publications'] }}</dd></div>
  </dl>

  @if (! empty($r['expertise']))
    <h3 class="rp__sub">{{ $panel->t('research_panel.expertise_title') }}</h3>
    <ul class="chip-list rp__chips">
      @foreach ($r['expertise'] as $area)
        <li class="chip">{{ $area }}</li>
      @endforeach
    </ul>
  @endif

  @if (! empty($r['qualifications']))
    <h3 class="rp__sub">{{ $panel->t('research_panel.qualifications_title') }}</h3>
    <ul class="rp__quals">
      @foreach ($r['qualifications'] as $q)
        <li><strong>{{ $q['degree'] }}</strong> <span>{{ $q['year'] }}@if ($q['institution']) &middot; {{ $q['institution'] }}@endif</span></li>
      @endforeach
    </ul>
  @endif

  <div class="rp__links">
    <a class="btn btn--primary btn--sm" href="https://vidwan.inflibnet.ac.in/profile/{{ $vidwanId }}" target="_blank" rel="noopener">{{ $panel->t('research_panel.full_profile_button') }} <x-icon name="arrow-up-right" size="15" /></a>
    @if ($r['orcid'])
      <a class="btn btn--ghost btn--sm" href="https://orcid.org/{{ $r['orcid'] }}" target="_blank" rel="noopener">{{ $panel->t('research_panel.orcid_button') }} {{ $r['orcid'] }}</a>
    @endif
    @if ($r['scholar'])
      <a class="btn btn--ghost btn--sm" href="{{ $r['scholar'] }}" target="_blank" rel="noopener">{{ $panel->t('research_panel.scholar_button') }}</a>
    @endif
    @if ($r['researcherid'])
      <a class="btn btn--ghost btn--sm" href="{{ $r['researcherid'] }}" target="_blank" rel="noopener">{{ $panel->t('research_panel.researcherid_button') }}</a>
    @endif
  </div>
  <p class="rp__note">{{ $panel->t('research_panel.note') }}</p>
</dialog>
