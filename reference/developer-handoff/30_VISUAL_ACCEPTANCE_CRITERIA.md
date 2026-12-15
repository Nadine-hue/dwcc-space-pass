# Visual acceptance criteria

## Approved Batch 4 integration baseline

For this integration branch, use a consistent responsive top-navigation shell rather than the historical sidebar. Dashboard, New Request, Calendar, inventory, Manage Sets, approvals, accountability, administration, and reports should share the approved typography, palette, page hierarchy, controls, cards, tables, filters, badges, buttons, and modal treatment. Confirm all role-specific links remain available and no legacy sidebar shell remains on authenticated pages. Maintain responsive layouts, visible keyboard focus, and non-clipping content. Calendar content must follow the approved privacy matrix and show generic occupancy states where detail is not authorized.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## No screenshots claimed

No connected capture capability was available through tool discovery. No ad-hoc headless browser/rendering was launched. Source inspection cannot certify rendered contrast,pixel-perfectness,responsiveness or live click behavior. `screenshots/README.md` is the capture checklist,not an image gallery. No screenshot or SVG rendering was fabricated. Original binaryassets copied without modification.

## Capture protocol

At1440×900,1366×768,1024×768,768×1024,390×844, use same stable fixture,time,timezone,account,resource list,fontnetwork state,scrollposition and browserzoom100% for Make and Laravel. Wait forfonts andphoto; capture fallback separately. Openeverymanifest screen including overlays/hidden role pages. Baseline filenames`SCR-###_<role>_<state>_<width>x<height>.png`. Recordsourcehashes and fixture hash so relative-seeddate drift doesn't invalidate comparison. Extra viewports799/800,1023/1024,1279/1280 test actual breakpoint boundaries. Sensitivecredentials/documentsredacted with syntheticfixtures only.

## Visual checklist per capture

- [ ] Sidebar fixed width256,background#dce6d7,border,p20,Logo/active button/help/footer; mobile closed/open and backdrop; no unintendeddesktopcollapserail.
- [ ] Stickywhiteheadermin80,wrapping,breadcrumb,notificationandprofilealignment; demo header reference preserved,productionremovalexplicitlyapproved.
- [ ] Interexactweights,size,lineheight/tracking; no fallback font comparison; logo10pxsubtitle recordedasexistinglimitation.
- [ ] Main20→32padding,max1450,backgroundphotooverlaystart320,allsections/cardsorderandgaps.
- [ ] Cardwhite,radius22,p20→24,border/shadows; upcoming off white#fcfdf9,26radius,3pxmutedsageleftborder,notbrightgreen/gradient.
- [ ] Buttonsmin44high,radius8,primary#285e45,hover#1b4933,secondarybordersandfocusrings; iconstroke1.6/custom paths not new library.
- [ ] Formlabels/controlheights/required fields/readonly values/validationmessages,reviewsandmodalsposition.
- [ ] Tablecolumnorder,paddings,striping,badges,numericAccountcount(without“accounts created”),pagination/emptycopy/scroll containment.
- [ ] Calendar308sidebaratxl,toolbar30pxarrows,Todaypill,tabs,min canvas width,hour84px,eventoverlaplanes/multidays,palettes/redaction/detailpane.
- [ ] Progresspercent/stagenames/people/statusbadge/history details; onlyapprovedtargetpolicyadjustmentsallowedwithwrittenreason.
- [ ] Modalfocus/backdrop/90dvhscroll/bodylock,close behavior; dropdownrightanchor/wrappingandviewportfit.
- [ ] Chartlabels/bars/legend/counts use matching dataset; noinventedtooltips.
- [ ] Empty/loading/error/success/disabled/hover/focus states and role-specific controls capturedbothsystems.
- [ ] No horizontalpageclipping;widecontentlocallyscrollable;mobileformstackandcardgridsmatch.
- [ ] Differencesloggedwithsource,screenshotpair,viewport,reason,owner decision; **never claim pixel perfect without comparison**.
