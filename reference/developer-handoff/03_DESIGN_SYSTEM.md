# Extracted design system

## Current Batch 4 integration override

The owner has approved a shared, responsive top-navigation shell for `revision/batch-4-integration`, superseding the historical 256px fixed sidebar as the current application shell. Preserve the established Inter typography, green palette, spacing, card and control language, focus treatment, and responsive behavior. Joana's source and the original sidebar geometry remain historical design evidence; apply compatible visual refinements through shared styles/components without replacing existing application behavior or hooks. See `CURRENT_SYSTEM_REQUIREMENTS.md` and the latest addendum in `REQUIREMENTS_DECISION_LOG.md` for approved location and calendar policy.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Semantic palette and usage

| Token | Exact value | Usage/source |
| --- | --- | --- |
| primary | #285e45 | Primary/active nav/progress; space-pass-ui primary, SpacePass sidebar |
| primary-hover | #1b4933 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| focus | #59866c | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| text-primary | #254633 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| page | #f7f9f3 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| sidebar | #dce6d7 | SpacePass aside |
| surface | #ffffff | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| card-border | #e0e7db | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| field-border | #acbfae | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| secondary-border | #afc3b0 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| table-head | #edf3e7 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| table-head-text | #3e5b47 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| table-border | #dde5d7 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| table-row-border | #e3e9dd | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| table-alternate | #fbfcf8 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| upcoming | #fcfdf9 | SpacePass.dashboard upcoming section |
| upcoming-border | #d4ded0 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| upcoming-accent | #8da591 | Upcoming 3px left border |
| chart | #6b9474 | Reports status/monthly bars |
| success-bg | #dcebd7 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| progress-track | #e0e9d9 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| notice-bg | #eef4e8 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |
| notice-text | #355343 | space-pass-ui.tsx / SpacePass.tsx; exact occurrence appendix below |

## Typography and resolved geometry

Authoritative root font is Inter,sans-serif imported in src/index.css:1; weights400/500/600/700/800. No local font binary. text-xs=.75rem/1rem (12/16px at default16px root), sm=.875rem/1.25rem (14/20), base=1rem/1.5rem (16/24), lg=1.125rem/1.75rem (18/28), xl=1.25rem/1.75rem (20/28), 2xl=1.5rem/2rem (24/32), 3xl=1.875rem/2.25rem (30/36), 4xl=2.25rem/2.5rem (36/40), 6xl=3.75rem/1 (60/60). Default weight400, medium500, semibold600, bold700, extrabold800. Main h1 3xl semibold tracking-tight(-.025em); Card h2 lg semibold; labels/body/tables sm; compact badge/caption xs; KPI3xl semibold, padStart(2,'0'). Landing h1 4xl→6xl at md. Logo institutional subtitle explicitly10px/16px, wordmark20px/20px extrabold. tracking-wide .025em,wider .05em,widest .1em; uppercase only labels marked in source.

Spacing unit .25rem: p3=12px,p4=16,p5=20,p6=24,p7=28,p8=32 at root16. Active sidebar w64=16rem(256px), no narrow collapsed variant; desktop lg margin-left64. Header min-h20=5rem(80px), flex wrap means not fixed height. Main px5(20)/py7(28), md:px8(32), max1450px. Card p5→md:p6, radius22px; upcoming p6→md:p8, radius26px,left3px; button/input min44px,radius8px; Modal max48rem(768px),90dvh scroll,p24,radius24px. Table min700px, th px16/py12,td px16/py16,line24px,max-w-sm24rem; row height is **content-dependent**, not fixed. Summary grid gap16,cols1→md2→xl4. Standard content gap20.

Native input placeholders have no explicit custom placeholder token; browser/Tailwind defaults are not claimed exact rendered RGB. Disabled primary uses slate600, secondary changes cursor only, field #eff2eb. Hover/focus classes are exact in component manifest. shadow-sm=0 1px 3px rgb(0 0 0/.1),0 1px 2px -1px rgb(0 0 0/.1); shadow-xl=0 20px 25px -5px/.1,0 8px 10px -6px/.1. All installed shadow/radius/typography tokens retained in JSON. Opacity suffixes such as /60 apply alpha to source color, not to child text.

## Breakpoints, depth and motion

md override50rem=800px, lg64rem=1024px,xl80rem=1280px; sm40rem/2xl96rem defaults. Do not use Tailwind's unmodified768px md. Active header z20, mobile overlayz30, sidebarz40, Modalz50, main isolated -z20 image. Calendar sticky day-headerz20; focus eventz10.

transition-colors/default150ms cubic-bezier(.4,0,.2,1); progress width transition motion-safe only. Spinner motion-safe animate-spin1s linear infinite. Legacy dashboard arrow transform transition is unmounted. No authored entrance,keyframe modal,drawer/sidebar,toast animation or skeleton exists. No global reduced-motion stylesheet; motion-safe wrappers respect user preference for those two active effects only. Native details opening is not a custom animation.

Calendar colors cycle four resource palettes: border#69a581/bg#e2f2e7/text#245a3c; #8d79bc/#eee8fa/#553981; #46a1b3/#e0f2f7/#216273; #c99148/#fff0da/#79501e. Timeline uses passed resourceNames index; monthly snippets incorrectly use legacy venues, causing possible palette mismatch for full resource names. Do not silently call this consistent color mapping. Event badges confirmed#cce5c1/#285e45; unavailable red100/red800; priority purple100/purple800; otherwise amber100/amber900. Shared Badge priority/unavailable falls through slate (not timeline badge styling).

## Complete literal palette with exact usage evidence

| Color | Source occurrences | Exact context location |
| --- | --- | --- |
| #285e45 | 49 | src/App.tsx:43, src/App.tsx:49, src/App.tsx:128, src/App.tsx:158, src/App.tsx:162, src/App.tsx:227, src/App.tsx:231, src/App.tsx:251, src/App.tsx:256, src/App.tsx:272, src/App.tsx:311, src/App.tsx:313, src/App.tsx:393, src/App.tsx:433, src/App.tsx:435, src/App.tsx:468, src/App.tsx:588, src/App.tsx:617, src/App.tsx:693, src/App.tsx:698, src/App.tsx:707, src/App.tsx:709, src/App.tsx:719, src/App.tsx:721, src/App.tsx:745, src/App.tsx:747, src/App.tsx:765, src/App.tsx:770, src/App.tsx:777, src/App.tsx:779, src/App.tsx:781, src/App.tsx:785, src/SpacePass.tsx:206, src/SpacePass.tsx:262, src/SpacePass.tsx:269, src/SpacePass.tsx:282, src/space-pass-account.tsx:29, src/space-pass-ui.tsx:5, src/space-pass-ui.tsx:6, src/space-pass-ui.tsx:17, src/space-pass-ui.tsx:82, src/space-pass-ui.tsx:108, src/space-pass-ui.tsx:111, src/space-pass-ui.tsx:158 |
| #78968a | 2 | src/App.tsx:47 |
| #dce5d9 | 2 | src/App.tsx:47, src/App.tsx:745 |
| #476b58 | 1 | src/App.tsx:47 |
| #1b4933 | 4 | src/App.tsx:49, src/App.tsx:745, src/space-pass-ui.tsx:5 |
| #77968a | 1 | src/App.tsx:49 |
| #a6b8ac | 3 | src/App.tsx:50, src/App.tsx:255, src/App.tsx:257 |
| #59866c | 21 | src/App.tsx:50, src/App.tsx:227, src/App.tsx:251, src/App.tsx:255, src/App.tsx:256, src/App.tsx:257, src/App.tsx:272, src/App.tsx:284, src/App.tsx:311, src/App.tsx:433, src/App.tsx:449, src/App.tsx:515, src/App.tsx:719, src/App.tsx:779, src/App.tsx:785, src/SpacePass.tsx:211, src/SpacePass.tsx:262, src/space-pass-ui.tsx:5, src/space-pass-ui.tsx:6, src/space-pass-ui.tsx:7, src/space-pass-ui.tsx:66 |
| #294738 | 2 | src/App.tsx:52, src/App.tsx:591 |
| #69a581 | 1 | src/App.tsx:84 |
| #e2f2e7 | 1 | src/App.tsx:84 |
| #245a3c | 1 | src/App.tsx:84 |
| #8d79bc | 1 | src/App.tsx:85 |
| #eee8fa | 1 | src/App.tsx:85 |
| #553981 | 1 | src/App.tsx:85 |
| #46a1b3 | 1 | src/App.tsx:86 |
| #e0f2f7 | 1 | src/App.tsx:86 |
| #216273 | 1 | src/App.tsx:86 |
| #c99148 | 1 | src/App.tsx:87 |
| #fff0da | 1 | src/App.tsx:87 |
| #79501e | 1 | src/App.tsx:87 |
| #e8ece9 | 3 | src/App.tsx:126, src/App.tsx:128, src/App.tsx:147 |
| #f9fbf9 | 1 | src/App.tsx:126 |
| #edf4e9 | 2 | src/App.tsx:128, src/App.tsx:740 |
| #566b60 | 1 | src/App.tsx:128 |
| #edf0ed | 2 | src/App.tsx:148, src/App.tsx:232 |
| #cce5c1 | 1 | src/App.tsx:162 |
| #f3f6f4 | 1 | src/App.tsx:213 |
| #457b58 | 8 | src/App.tsx:223, src/App.tsx:227, src/App.tsx:514, src/App.tsx:580, src/App.tsx:605, src/App.tsx:734, src/SpacePass.tsx:278 |
| #355343 | 11 | src/App.tsx:227, src/App.tsx:251, src/App.tsx:272, src/App.tsx:311, src/App.tsx:433, src/App.tsx:435, src/App.tsx:465, src/App.tsx:792, src/SpacePass.tsx:285, src/space-pass-records.tsx:144, src/space-pass-ui.tsx:23 |
| #edf4e7 | 1 | src/App.tsx:227 |
| #f7f9f6 | 1 | src/App.tsx:227 |
| #eef3e8 | 4 | src/App.tsx:251, src/App.tsx:311, src/App.tsx:433, src/App.tsx:442 |
| #dce9d8 | 7 | src/App.tsx:251, src/App.tsx:311, src/App.tsx:433, src/App.tsx:435, src/App.tsx:468, src/App.tsx:779, src/App.tsx:785 |
| #9cbaa5 | 2 | src/App.tsx:256, src/App.tsx:785 |
| #e6efdf | 2 | src/App.tsx:256, src/App.tsx:600 |
| #d7e7ce | 1 | src/App.tsx:256 |
| #c9ddbe | 1 | src/App.tsx:256 |
| #e0e7dc | 2 | src/App.tsx:262, src/App.tsx:268 |
| #d5e0d0 | 6 | src/App.tsx:264, src/App.tsx:283, src/App.tsx:298, src/App.tsx:419, src/App.tsx:447, src/App.tsx:462 |
| #edf3e7 | 10 | src/App.tsx:264, src/App.tsx:418, src/App.tsx:531, src/App.tsx:545, src/App.tsx:783, src/SpacePass.tsx:269, src/SpacePass.tsx:271, src/space-pass-ui.tsx:6, src/space-pass-ui.tsx:142, src/space-pass-ui.tsx:158 |
| #f3f5ef | 1 | src/App.tsx:268 |
| #eaf1e3 | 3 | src/App.tsx:272, src/App.tsx:390, src/App.tsx:465 |
| #b6cfa9 | 1 | src/App.tsx:280 |
| #254633 | 11 | src/App.tsx:385, src/App.tsx:461, src/App.tsx:472, src/App.tsx:690, src/App.tsx:715, src/SpacePass.tsx:259, src/space-pass-account.tsx:21, src/space-pass-account.tsx:27, src/space-pass-records.tsx:144, src/space-pass-ui.tsx:7, src/space-pass-ui.tsx:158 |
| #b9cbb7 | 1 | src/App.tsx:389 |
| #64776b | 2 | src/App.tsx:414, src/App.tsx:415 |
| #f8faf5 | 3 | src/App.tsx:447, src/App.tsx:466, src/App.tsx:586 |
| #dce5d7 | 9 | src/App.tsx:466, src/App.tsx:586, src/App.tsx:781, src/SpacePass.tsx:210, src/space-pass-forms.tsx:15, src/space-pass-records.tsx:64, src/space-pass-records.tsx:148, src/space-pass-ui.tsx:27, src/space-pass-ui.tsx:150 |
| #bdceba | 1 | src/App.tsx:512 |
| #769d80 | 1 | src/App.tsx:586 |
| #edf4e8 | 1 | src/App.tsx:586 |
| #e1eadb | 1 | src/App.tsx:588 |
| #dce4d6 | 2 | src/App.tsx:690, src/space-pass-account.tsx:27 |
| #75957e | 1 | src/App.tsx:691 |
| #c0c8bc | 1 | src/App.tsx:697 |
| #edf3e9 | 2 | src/App.tsx:710, src/App.tsx:777 |
| #f7f9f3 | 2 | src/App.tsx:715, src/SpacePass.tsx:259 |
| #d3dece | 2 | src/App.tsx:716, src/SpacePass.tsx:260 |
| #dce6d7 | 2 | src/App.tsx:716, src/SpacePass.tsx:260 |
| #b9cdbf | 1 | src/App.tsx:722 |
| #cad8cb | 1 | src/App.tsx:722 |
| #466452 | 1 | src/App.tsx:722 |
| #849e91 | 1 | src/App.tsx:723 |
| #edf0e9 | 1 | src/App.tsx:726 |
| #dbe2d8 | 1 | src/App.tsx:727 |
| #e5eae2 | 3 | src/App.tsx:728, src/SpacePass.tsx:271 |
| #dae4de | 1 | src/App.tsx:731 |
| #698b7d | 1 | src/App.tsx:731 |
| #b1c7b6 | 1 | src/App.tsx:740 |
| #93a99f | 1 | src/App.tsx:743 |
| #e0e7db | 3 | src/App.tsx:743, src/SpacePass.tsx:246, src/space-pass-ui.tsx:9 |
| #d7e5d9 | 1 | src/App.tsx:744 |
| #376c4e | 1 | src/App.tsx:744 |
| #355344 | 1 | src/App.tsx:744 |
| #6b8d78 | 1 | src/App.tsx:756 |
| #294d38 | 3 | src/App.tsx:759, src/App.tsx:767, src/App.tsx:770 |
| #5c7c66 | 1 | src/App.tsx:770 |
| #e2e9df | 2 | src/App.tsx:777, src/SpacePass.tsx:276 |
| #91a79a | 2 | src/App.tsx:779 |
| #bdcbbf | 1 | src/App.tsx:779 |
| #edf3e8 | 1 | src/App.tsx:779 |
| #536956 | 1 | src/App.tsx:779 |
| #dce4db | 1 | src/App.tsx:779 |
| #f0f5eb | 1 | src/App.tsx:781 |
| #618671 | 1 | src/App.tsx:781 |
| #d7e5d8 | 1 | src/App.tsx:781 |
| #f0f5e9 | 3 | src/App.tsx:781, src/SpacePass.tsx:214, src/space-pass-forms.tsx:102 |
| #dce5d6 | 1 | src/App.tsx:781 |
| #849c90 | 1 | src/App.tsx:781 |
| #c5d6bf | 1 | src/App.tsx:783 |
| #dbe4d6 | 1 | src/App.tsx:789 |
| #dce7d5 | 1 | src/App.tsx:791 |
| #c5d6c7 | 1 | src/App.tsx:792 |
| #d4ded0 | 1 | src/SpacePass.tsx:206 |
| #8da591 | 1 | src/SpacePass.tsx:206 |
| #fcfdf9 | 1 | src/SpacePass.tsx:206 |
| #91aa94 | 1 | src/SpacePass.tsx:206 |
| #f6f8f2 | 1 | src/SpacePass.tsx:210 |
| #bdd2b4 | 1 | src/SpacePass.tsx:246 |
| #eff5e8 | 1 | src/SpacePass.tsx:246 |
| #bbceba | 1 | src/SpacePass.tsx:263 |
| #cedccb | 1 | src/SpacePass.tsx:263 |
| #3f5e47 | 1 | src/SpacePass.tsx:263 |
| #183527 | 2 | src/SpacePass.tsx:265, src/space-pass-ui.tsx:57 |
| #e6ecdf | 1 | src/SpacePass.tsx:267 |
| #cdddc4 | 1 | src/SpacePass.tsx:270 |
| #f1f6e9 | 1 | src/SpacePass.tsx:270 |
| #ccd9c4 | 1 | src/SpacePass.tsx:271 |
| #d5e0cd | 1 | src/SpacePass.tsx:274 |
| #edf3e5 | 1 | src/SpacePass.tsx:274 |
| #8ba395 | 1 | src/SpacePass.tsx:276 |
| #cfddc5 | 1 | src/SpacePass.tsx:279 |
| #f8faf4 | 1 | src/SpacePass.tsx:279 |
| #3d6047 | 1 | src/SpacePass.tsx:279 |
| #bfceb5 | 1 | src/SpacePass.tsx:281 |
| #f0f5e8 | 1 | src/SpacePass.tsx:281 |
| #b7cdb0 | 1 | src/SpacePass.tsx:282 |
| #dae5d5 | 1 | src/SpacePass.tsx:285 |
| #f5f8f0 | 1 | src/space-pass-account.tsx:21 |
| #163e2d | 1 | src/space-pass-account.tsx:23 |
| #f3f6ee | 1 | src/space-pass-forms.tsx:18 |
| #c9d9c2 | 2 | src/space-pass-forms.tsx:106, src/space-pass-ui.tsx:23 |
| #f4f7ee | 1 | src/space-pass-forms.tsx:106 |
| #cfddc7 | 1 | src/space-pass-forms.tsx:114 |
| #f2f6ec | 1 | src/space-pass-records.tsx:64 |
| #f3f6ed | 1 | src/space-pass-records.tsx:82 |
| #6b9474 | 2 | src/space-pass-records.tsx:144, src/space-pass-records.tsx:147 |
| #e5eddf | 1 | src/space-pass-records.tsx:147 |
| #afc3b0 | 1 | src/space-pass-ui.tsx:6 |
| #acbfae | 1 | src/space-pass-ui.tsx:7 |
| #eff2eb | 1 | src/space-pass-ui.tsx:7 |
| #dcebd7 | 1 | src/space-pass-ui.tsx:17 |
| #eef4e8 | 1 | src/space-pass-ui.tsx:23 |
| #acc4ac | 1 | src/space-pass-ui.tsx:65 |
| #fafcf7 | 1 | src/space-pass-ui.tsx:65 |
| #e0e9d9 | 1 | src/space-pass-ui.tsx:107 |
| #cfddc6 | 1 | src/space-pass-ui.tsx:110 |
| #f4f8ee | 1 | src/space-pass-ui.tsx:110 |
| #bcd2b4 | 1 | src/space-pass-ui.tsx:124 |
| #eff5e9 | 1 | src/space-pass-ui.tsx:124 |
| #dfe6da | 1 | src/space-pass-ui.tsx:124 |
| #dde5d7 | 1 | src/space-pass-ui.tsx:142 |
| #3e5b47 | 1 | src/space-pass-ui.tsx:142 |
| #e3e9dd | 1 | src/space-pass-ui.tsx:143 |
| #fbfcf8 | 1 | src/space-pass-ui.tsx:143 |
| #bccdb6 | 1 | src/space-pass-ui.tsx:158 |

## Used Tailwind color values (installed4.2.2)

| CSS variable | Resolved exact value |
| --- | --- |
| --color-amber-100 | oklch(96.2% 0.059 95.617) |
| --color-amber-50 | oklch(98.7% 0.022 95.277) |
| --color-amber-700 | oklch(55.5% 0.163 48.998) |
| --color-amber-800 | oklch(47.3% 0.137 46.201) |
| --color-amber-900 | oklch(41.4% 0.112 45.904) |
| --color-blue-600 | oklch(54.6% 0.245 262.881) |
| --color-purple-100 | oklch(94.6% 0.033 307.174) |
| --color-purple-800 | oklch(43.8% 0.218 303.724) |
| --color-red-100 | oklch(93.6% 0.032 17.717) |
| --color-red-200 | oklch(88.5% 0.062 18.334) |
| --color-red-50 | oklch(97.1% 0.013 17.38) |
| --color-red-700 | oklch(50.5% 0.213 27.518) |
| --color-red-800 | oklch(44.4% 0.177 26.899) |
| --color-slate-100 | oklch(96.8% 0.007 247.896) |
| --color-slate-200 | oklch(92.9% 0.013 255.508) |
| --color-slate-600 | oklch(44.6% 0.043 257.281) |
| --color-slate-700 | oklch(37.2% 0.044 257.287) |
