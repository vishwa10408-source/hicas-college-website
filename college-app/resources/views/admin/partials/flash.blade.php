{{-- Success / error messages after a form is saved. All text is escaped with {{ }}. --}}
@if (session('status'))
  <div class="adm-alert adm-alert--ok" role="status"><x-icon name="check" size="18" /> <span>{{ session('status') }}</span></div>
@endif
@if (session('error'))
  <div class="adm-alert adm-alert--error" role="alert"><x-icon name="alert-circle" size="18" /> <span>{{ session('error') }}</span></div>
@endif
