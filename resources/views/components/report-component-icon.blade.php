@props(['component'])
<span class="sp-component-icon" aria-hidden="true">
    @switch($component)
        @case('Application Server')<svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="7" rx="1.5"/><rect x="4" y="14" width="16" height="7" rx="1.5"/><path d="M7 6.5h.01M7 17.5h.01M11 6.5h6M11 17.5h6"/></svg>@break
        @case('Database Connection')<svg viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/></svg>@break
        @case('Database Migrations')<svg viewBox="0 0 24 24"><path d="M4 7h13l-3-3M20 17H7l3 3"/><path d="M17 7a7 7 0 0 1 2.1 5M7 17a7 7 0 0 1-2.1-5"/></svg>@break
        @case('Document Storage')<svg viewBox="0 0 24 24"><path d="M6 3h8l5 5v13H6zM14 3v6h5M9 14h7M9 17h7"/></svg>@break
        @case('Mail Configuration')<svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>@break
        @case('Background Jobs')<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 7v5l3 2M5 4 3 6M19 4l2 2"/></svg>@break
        @default<svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="14" rx="2"/><path d="M8 9h8M8 13h8"/></svg>
    @endswitch
</span>
