# Responsive behavior and accessibility

## Current Batch 4 integration override

The approved shell is responsive top navigation, not a fixed sidebar. Navigation and dropdowns must work with keyboard and touch, expose visible focus and current-page state, and keep role-authorized destinations reachable without clipping at mobile widths. Preserve the established breakpoints and page-specific scroll containers. Interactive tabs must have real tab panels and keyboard semantics; page-navigation tabs should be ordinary links. Verify mobile menu focus, Escape behavior, active link semantics, and non-clipping in runtime before claiming accessibility completion.

## Authority and evidence — Option A

The owner selected **Option A: follow the latest Figma Make project**. Authority is: **latest owner decisions → current source and verified application behavior → updated confirmed business requirements → updated approved ERD/MySQL schema when supplied → implementation recommendations**. The ERD, SQL, and target Laravel repository remain unavailable. All suggested database structures and routes are PROVISIONAL, not approved migrations.

VERIFIED means source-confirmed, not browser-tested. SIMULATED means mock/local behavior. PARTIAL means incomplete. MISSING means absent. PROPOSED means recommended production implementation. CONFLICT means an unresolved current inconsistency, not a superseded scope disagreement. UNRESOLVED requires a real decision. INACCESSIBLE identifies unavailable evidence. Original code examples/snapshots show prototype mechanisms, not production authentication or persistence. Historical restrictions are recorded only in `REQUIREMENTS_DECISION_LOG.md` as superseded.

## Existing responsive source, not screenshot-certified

md800,lg1024,xl1280,sm640,2xl1536 at16pxroot. Workspace fixed256sidebarlg,hidden overlay nav below; width not collapsible on desktop. Headersticky80minwrap; content20px→32pxpadding,max1450px. Tables700minoverflowx; modalmax768/90dvhscroll andp16overlay. Publicauthasidehiddenbelow800; grid42/58above; cards/filters/formsstack1→2→applicable3or4. Calendar sidebar308pxandmainonlyat1280,belowaside2colat800or1mobile; weeklymin1050,daily420,monthly770; own scrollmax740h. No horizontalpageclipping shouldhide tabledata. Notificationpopupmin(340px,85vw); profile256pxrightanchor.

## Existing accessibility

Semanticbuttons/native form controls,label wrappers,fieldset inlegacy,tablethscope. Most targetsmin44pxhigh,focusring#59866c; minwidth44foriconbuttonsbutcalendararrows30pxwide. Modal roledialog/aria-modal/labelledby,bodylock,initialfocusfirstcontrol,Tab/ShiftTabwrap,Escape,outside click,focus restore. Staticmodal-titleID assumesonenestedmodalatmost; noassistiveinertbackgroundfeature. Tabs arrows/Home/End,aria-selected,rovingtabindex; sharedTabsdoesnotprovidetabpanel aria-controls relationship,Calendardoes. Calendardatearia-label/pressed/currentdate and scrollable canvas labels. Alertsrolealert/status,progress bar accessible values/summary,SVGdistributionroleimg/label. Icondecorativeariahidden;photoaltandSVGfallback. Signatureimagealtandfallback. Motion-safe progress/spinneronly.

## Limitations requiring verification

Source alone cannot certify WCAGcontrast,screenreaderreadingorder,keyboardusabilityoralltouchdimensions. Logo10pxcopy,calendararrow30pxwidth,smallcheckbox16pxbutlabeltarget44px,summary/statecaptionxs; no automatic focus after every page navigation,no mobile nav focus trap,dropdown outside/Escnotimplemented,modalhiddenfieldsquerymayincludenonvisiblecontrols. Nativevalidationerrorsnotalllinkedwithdescribedby; noARIAerror-summary focus system. Snapshot/screenreadertestingneeded. Documentaccessibilityfixesseparatelywithoutredesigningapprovedvisuals.

## Matching viewport protocol

CapturebothreferenceandLaravelat1440×900,1366×768,1024×768,768×1024,390×844; use800pxboundaryand1280pxtestsaswell.768pxisbelowcustommd,notassumedtablet2columns. Samebrowserzoom100%,fontloaded,systemdate/timezone,dataset,role,page,scroll,modalstate. Recordactualrenderingdifferencebeforemakingchanges. Capturechecklist30andscreenshots/README; nobrowsercapturemadehere.
