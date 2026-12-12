{{--
    Frequently asked questions (used on Home and Programme).
    Uses native <details>/<summary>, so it opens and closes without JavaScript.
    Answers avoid unconfirmed facts and point to the official source instead.
--}}
@php $dept = config('department'); @endphp
<div class="faq">
  <details>
    <summary>What is B.Sc. Information Technology? <x-icon name="chevron-down" /></summary>
    <div class="faq__answer">
      <p>It is an undergraduate degree focused on how information systems are built and run: programming,
        databases, web technologies, computer networks, security and cloud computing. The emphasis is on
        applying technology to solve practical problems.</p>
    </div>
  </details>
  <details>
    <summary>How is B.Sc. IT different from B.Sc. Computer Science? <x-icon name="chevron-down" /></summary>
    <div class="faq__answer">
      <p>The two overlap a lot. Computer Science usually goes deeper into theory, such as algorithms and
        computation. Information Technology leans towards applying technology: building applications,
        managing data, and running networks and systems for organisations.</p>
    </div>
  </details>
  <details>
    <summary>Who can apply, and how? <x-icon name="chevron-down" /></summary>
    <div class="faq__answer">
      <p>Eligibility is set by the college as per university norms. Applications are made online through the
        <a href="{{ $dept['links']['admissions'] }}" target="_blank" rel="noopener">college admission portal</a>.
        For specific questions, please <a href="{{ route('contact') }}">contact the college</a>.</p>
    </div>
  </details>
  <details>
    <summary>Do I need to know programming before joining? <x-icon name="chevron-down" /></summary>
    <div class="faq__answer">
      <p>No. The first year starts with programming fundamentals, so curiosity and a willingness to practise
        matter more than previous experience.</p>
    </div>
  </details>
  <details>
    <summary>What can I do after graduating? <x-icon name="chevron-down" /></summary>
    <div class="faq__answer">
      <p>You can start a career in roles such as software or web development, system and network
        administration, database work, data analysis or IT support, or continue to higher studies like
        M.Sc. IT, MCA or an MBA. See <a href="{{ route('careers') }}">Careers &amp; higher studies</a>.</p>
    </div>
  </details>
</div>
