# Integration defense: 60 panel questions and answers

**How to use:** practice each **Oral answer** aloud, then use **Evidence / demonstration** when asked to prove it. All evidence is from current source unless marked otherwise. Existing automated tests were inspected but not run for this reviewer; browser/API/database behavior here is **not runtime verified**. Linked paths are relative to this file. Demonstrations that only read data are safe for the live system. Use an isolated demo environment for any write.

## A. API fundamentals

### 1. What is an API in this project?
**Oral answer:** An API is an agreed way for software parts to request and exchange data. Our availability JSON endpoints let our own JavaScript ask Laravel about dates and resources.
**Evidence / demonstration:** The four GET route registrations are in [web.php](../../../routes/web.php#L59); [AvailabilityMonthController::__invoke](../../../app/Http/Controllers/AvailabilityMonthController.php#L19) responds with JSON. Open the browser Network tab while using the date picker.

### 2. Is every Laravel route a REST API?
**Oral answer:** No. Most routes render HTML or process forms; only specific availability routes return JSON.
**Evidence / demonstration:** Compare [dashboard/report web routes](../../../routes/web.php#L44), [CSV export route](../../../routes/web.php#L48), and [availability routes](../../../routes/web.php#L59). Check each controller's return type.

### 3. What does `JsonResponse` mean?
**Oral answer:** Laravel sends structured JSON data and a JSON content type for JavaScript to read.
**Evidence / demonstration:** [RequestAvailabilityPreviewController::__invoke](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19) returns `JsonResponse`; its actual keys are `complete`, `valid`, `errors`, `facility`, and `equipment` at [lines 57–83](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L57).

### 4. Does a JSON response prove the application offers a public API?
**Oral answer:** No. These routes are inside the session-authenticated web route group for our own interface, with role checks.
**Evidence / demonstration:** Trace [web.php](../../../routes/web.php#L40) through `auth`, `active`, `verified`, and role middleware to the availability routes. Do not claim a versioned public endpoint or API-key contract.

## B. Internal and external APIs

### 5. Which integration is clearly internal?
**Oral answer:** The date picker and availability preview use browser `fetch()` to call Laravel JSON routes on the same application.
**Evidence / demonstration:** [app.js](../../../resources/js/app.js#L445) fetches the month URL with same-origin credentials; [web.php](../../../routes/web.php#L59) registers its backend route. Observe it in DevTools.

### 6. Is the calendar connected to Google or Outlook Calendar?
**Oral answer:** The inspected calendar uses our own routes and native JavaScript; no Google or Outlook Calendar API call was found.
**Evidence / demonstration:** Follow `fetch()` calls in [app.js](../../../resources/js/app.js#L445) to [AvailabilityMonthController](../../../app/Http/Controllers/AvailabilityMonthController.php#L19). Search dependencies and application code for provider SDKs; label actual remote integration unverified, not assumed.

### 7. Is a PHP library the same as an external API?
**Oral answer:** No. A library runs as part of our application; an external API sends requests to another service.
**Evidence / demonstration:** `fputcsv()` runs locally in [ReservationReportController::export](../../../app/Http/Controllers/ReservationReportController.php#L33). It makes no external network call.

### 8. Is SMTP a REST API?
**Oral answer:** No. SMTP is a mail delivery protocol. Laravel can send verification and recovery mail through configured mail transport, but delivery needs separate confirmation.
**Evidence / demonstration:** [verification routes](../../../routes/web.php#L41) and [PasswordResetController::send](../../../app/Http/Controllers/PasswordResetController.php#L12) initiate messages; do not display mail credentials or claim live delivery from code alone.

## C. Calendar and scheduling

### 9. What loads the monthly availability calendar?
**Oral answer:** JavaScript requests the month endpoint, Laravel validates the query, then a service calculates the calendar data.
**Evidence / demonstration:** [app.js fetch](../../../resources/js/app.js#L445) → [AvailabilityMonthController::__invoke](../../../app/Http/Controllers/AvailabilityMonthController.php#L19) → [AvailabilityMonthService::evaluate](../../../app/Services/AvailabilityMonthService.php#L16). Change month and inspect Network.

### 10. What does a preview request check?
**Oral answer:** It validates the requested times and resource selections, checks permission, and returns facility and equipment availability.
**Evidence / demonstration:** [Preview controller](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L22) validates `kind`, times, resource IDs, and equipment IDs; [lines 53–83](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L53) build the response. Use a valid GET query in a logged-in session.

### 11. Does a green calendar day guarantee a reservation?
**Oral answer:** No. Availability may change after preview; submission must check again against current records.
**Evidence / demonstration:** [RequestController::save](../../../app/Http/Controllers/RequestController.php#L191) runs submission in a transaction; [AvailabilityService](../../../app/Services/AvailabilityService.php#L23) uses row locks when in a transaction. Demonstrate only with an isolated test database.

### 12. What counts as an overlapping interval?
**Oral answer:** The intervals overlap when each starts before the other ends. Touching endpoints do not overlap.
**Evidence / demonstration:** See [ReservationInterval::overlaps](../../../app/Support/ReservationInterval.php), called by [AvailabilityService::facility](../../../app/Services/AvailabilityService.php#L41). Example: 09:00–10:00 and 10:00–11:00 touch; 09:00–10:01 and 10:00–11:00 overlap.

## D. HTTP methods and status codes

### 13. Why are availability routes GET?
**Oral answer:** They read and calculate availability without saving a reservation.
**Evidence / demonstration:** [web.php](../../../routes/web.php#L59) declares GET; [preview controller](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L19) reads query parameters and responds with JSON. Refreshing should not create a request.

### 14. Why is account creation POST?
**Oral answer:** It changes stored data, so it uses a form submission method for writes.
**Evidence / demonstration:** [admin user route](../../../routes/web.php#L110) is POST and calls [AdminUserController::store](../../../app/Http/Controllers/AdminUserController.php#L44). Do not run it against live data during this audit.

### 15. What can cause a 403 from availability preview?
**Oral answer:** An authenticated user may lack permission for that request type or schedule resource.
**Evidence / demonstration:** [Preview controller](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L35) uses `Gate::authorize`; role middleware is in [web.php](../../../routes/web.php#L52). Use a harmless GET with a forbidden role in a demo environment.

### 16. What can cause a 422?
**Oral answer:** The query or form fails validation, for example an invalid month or reversed date range.
**Evidence / demonstration:** [month controller validation](../../../app/Http/Controllers/AvailabilityMonthController.php#L22) requires `Y-m`, `start`/`end` mode; [report filters](../../../app/Http/Controllers/ReservationReportController.php#L64) require `to` after or equal to `from`. Set `Accept: application/json` to inspect JSON validation errors.

## E. Frontend and backend integration

### 17. How does the frontend receive full pages?
**Oral answer:** Laravel renders Blade templates on the server and sends HTML.
**Evidence / demonstration:** [ReservationReportController::index](../../../app/Http/Controllers/ReservationReportController.php#L15) returns `view('reports.index', ...)`; open Reports and inspect the HTML response.

### 18. How does the frontend receive availability without a full reload?
**Oral answer:** Native JavaScript `fetch()` requests JSON and updates the existing page.
**Evidence / demonstration:** [app.js](../../../resources/js/app.js#L445) includes `Accept: application/json` and `credentials: 'same-origin'`, then calls `response.json()` at [line 449](../../../resources/js/app.js#L449). Inspect Fetch/XHR.

### 19. Does JavaScript decide authorization?
**Oral answer:** No. JavaScript improves the interface; Laravel middleware and policies enforce access on the server.
**Evidence / demonstration:** [role middleware routes](../../../routes/web.php#L52), [Gate calls](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L35), and [download policy](../../../app/Http/Controllers/RequestController.php#L142) remain effective if someone sends a direct HTTP request.

### 20. What happens after a successful draft submission?
**Oral answer:** The controller redirects to the saved request or draft page with a session status message.
**Evidence / demonstration:** [RequestController::save](../../../app/Http/Controllers/RequestController.php#L213) returns `redirect()->route(...)->with('status', ...)`; it does not return an API JSON object.

## F. MVC and architecture

### 21. What is MVC here?
**Oral answer:** Routes call controllers, controllers coordinate models/services, and Blade views present HTML.
**Evidence / demonstration:** Trace [report route](../../../routes/web.php#L47) → [ReservationReportController::index](../../../app/Http/Controllers/ReservationReportController.php#L15) → [ReservationReportService::results](../../../app/Services/ReservationReportService.php#L36) → [report view](../../../resources/views/reports/index.blade.php#L1).

### 22. Why have a service layer if Laravel already has controllers?
**Oral answer:** Services hold reusable business calculations so controllers stay focused on HTTP requests and responses.
**Evidence / demonstration:** [AvailabilityMonthController](../../../app/Http/Controllers/AvailabilityMonthController.php#L64) delegates to [AvailabilityMonthService::evaluate](../../../app/Services/AvailabilityMonthService.php#L16). Both requester and schedule routes reuse it.

### 23. Is this a microservice system?
**Oral answer:** The inspected application is one Laravel application with internal layers and one web route file, not separately deployed microservices.
**Evidence / demonstration:** [web routes](../../../routes/web.php), [controllers](../../../app/Http/Controllers/), [services](../../../app/Services/), and [Blade views](../../../resources/views/) are in the same repository. A service class is not a network microservice.

### 24. Where does MySQL fit?
**Oral answer:** Eloquent models read and write MySQL records behind the controllers and services.
**Evidence / demonstration:** [ReservationReportService::scopedQuery](../../../app/Services/ReservationReportService.php#L77) creates an Eloquent `Request` query; [AvailabilityService::facility](../../../app/Services/AvailabilityService.php#L33) reads reservation rows.

## G. Authentication and authorization

### 25. How does login work?
**Oral answer:** Laravel checks email, password, and active status, then starts a server-backed session.
**Evidence / demonstration:** [AuthController::login](../../../app/Http/Controllers/AuthController.php#L21) calls `Auth::attempt` with `active => true`; [routes](../../../routes/web.php#L40) protect application pages with `auth`, `active`, and `verified`.

### 26. Is the availability endpoint protected by Bearer tokens?
**Oral answer:** No Bearer token mechanism is shown for these web routes; browser session cookies authenticate them.
**Evidence / demonstration:** [web.php](../../../routes/web.php#L40) uses web authentication middleware; [app.js](../../../resources/js/app.js#L445) sets `credentials: 'same-origin'`. Do not invent a JWT or API key for Postman.

### 27. What is the difference between authentication and authorization?
**Oral answer:** Authentication identifies the signed-in person; authorization decides what that person may see or do.
**Evidence / demonstration:** [auth route group](../../../routes/web.php#L40) identifies users; [RequestController::serveDocument](../../../app/Http/Controllers/RequestController.php#L142) checks the request `view` policy. Try an unauthorized document URL only with synthetic test records.

### 28. How are email-unverified users restricted?
**Oral answer:** They can reach verification pages but the main application routes require Laravel's `verified` middleware.
**Evidence / demonstration:** [web.php](../../../routes/web.php#L41) provides verification notice/link and wraps app routes under `verified` at [line 44](../../../routes/web.php#L44).

## H. Email integration

### 29. How does a verification link get accepted?
**Oral answer:** Laravel's signed verification route checks the signed URL and fulfills the verification request.
**Evidence / demonstration:** [web.php](../../../routes/web.php#L42) uses `EmailVerificationRequest`, `signed`, and throttling. This is evidence of implementation, not delivery to a real inbox.

### 30. Can a user resend verification mail?
**Oral answer:** Yes, an authenticated user can request another verification notification, subject to throttling.
**Evidence / demonstration:** [verification.send](../../../routes/web.php#L43) calls `sendEmailVerificationNotification()` and uses `throttle:6,1`. Do not send actual mail during this review.

### 31. How is password recovery initiated?
**Oral answer:** A user submits an email; Laravel's password broker requests a reset link through the configured transport.
**Evidence / demonstration:** [PasswordResetController::send](../../../app/Http/Controllers/PasswordResetController.php#L12), with [forgot-password route](../../../routes/web.php#L34). Do not expose real reset tokens.

### 32. Is live external email delivery proven?
**Oral answer:** No. Source proves the mail workflow is called, but live transport and inbox delivery require separate runtime evidence.
**Evidence / demonstration:** Show [verification route](../../../routes/web.php#L43) and [password broker call](../../../app/Http/Controllers/PasswordResetController.php#L12); check a safe mail test environment rather than claiming production delivery.

## I. Import and export

### 33. Which structured file export is implemented?
**Oral answer:** Filtered reservation reports download as CSV.
**Evidence / demonstration:** [reports.export route](../../../routes/web.php#L48), [ReservationReportController::export](../../../app/Http/Controllers/ReservationReportController.php#L27), and [Export CSV link](../../../resources/views/reports/index.blade.php#L25). Download only nonpersonal demo data for presentation.

### 34. How does the CSV writer escape fields?
**Oral answer:** PHP `fputcsv()` quotes comma-containing fields; a separate helper prefixes formula-looking cells.
**Evidence / demonstration:** [export method](../../../app/Http/Controllers/ReservationReportController.php#L33) uses `fputcsv`; [safeCsvCell](../../../app/Http/Controllers/ReservationReportController.php#L56) handles spreadsheet formula prefixes. Inspect generated text, not just Excel's display.

### 35. Do we support Excel `.xlsx`?
**Oral answer:** No native XLSX import or export. Excel can open our CSV, which remains a CSV file.
**Evidence / demonstration:** [export filename and content type](../../../app/Http/Controllers/ReservationReportController.php#L49) end in `.csv`/`text/csv`; no XLSX route in [web.php](../../../routes/web.php).

### 36. Can the administrator upload a CSV to create hundreds of users?
**Oral answer:** No. User Management currently submits one account at a time.
**Evidence / demonstration:** [admin users route](../../../routes/web.php#L110) calls singular [AdminUserController::store](../../../app/Http/Controllers/AdminUserController.php#L44). No bulk upload or import preview route is registered.

## J. Data interoperability

### 37. What is data interoperability?
**Oral answer:** It means different systems can interpret and exchange the same data under an agreed format and meaning.
**Evidence / demonstration:** The [CSV headings](../../../app/Services/ReservationReportService.php#L17) provide human-readable data, but no versioned external contract; future consumers need field and timezone definitions.

### 38. Does internal JSON automatically make us interoperable with other schools?
**Oral answer:** No. A controlled external interface needs documented schema, permissions, versioning, and stable semantics.
**Evidence / demonstration:** [preview JSON](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L77) is guarded by web sessions in [web.php](../../../routes/web.php#L40). It is for this frontend.

### 39. Would `.ics` be useful?
**Oral answer:** It could be a future way to share approved reservation events with calendar programs, but it is not currently implemented.
**Evidence / demonstration:** [calendar route](../../../routes/web.php#L86) renders the app calendar; no `.ics` route is registered in [web.php](../../../routes/web.php).

### 40. Why is GIFT not relevant?
**Oral answer:** GIFT exchanges quiz questions, while DWCC Space Pass stores requests, resources, approvals, and schedules.
**Evidence / demonstration:** Compare [request/resource routes](../../../routes/web.php#L52) with absence of question-bank routes. Do not present GIFT as a required reservation format.

## K. File security

### 41. What supporting file types can a requester upload?
**Oral answer:** PDF, PNG, and JPEG for Facility Letter of Intent or floor plan, up to 1 MiB per file.
**Evidence / demonstration:** [RequestDocumentService::TYPES](../../../app/Services/RequestDocumentService.php#L19) and [store size check](../../../app/Services/RequestDocumentService.php#L28). Try an invalid file only in an isolated demo database.

### 42. Does checking the filename extension suffice?
**Oral answer:** No. The service also checks detected MIME and basic PDF or image readability.
**Evidence / demonstration:** [RequestDocumentService::store](../../../app/Services/RequestDocumentService.php#L29). A renamed text file with `.pdf` should fail; this still is not full malware scanning.

### 43. Can a student download another student's attachment by guessing its URL?
**Oral answer:** The endpoint checks the logged-in user's permission on the request and whether the document belongs to it.
**Evidence / demonstration:** [RequestController::serveDocument](../../../app/Http/Controllers/RequestController.php#L139); existing denial assertion in [Phase6CSubmissionTest](../../../tests/Feature/Phase6CSubmissionTest.php#L134). The test's presence is not a fresh pass result.

### 44. How is signature-image integrity protected?
**Oral answer:** Images are re-encoded, stored privately, versioned, and checked by SHA-256 before use.
**Evidence / demonstration:** [SignatureImageService::replace](../../../app/Services/SignatureImageService.php#L73) and [validated](../../../app/Services/SignatureImageService.php#L32). Upload also requires current password and consent in [SignatureUploadRequest](../../../app/Http/Requests/SignatureUploadRequest.php#L23).

## L. Database integration

### 45. Do Laravel migrations count as SQL export?
**Oral answer:** No. Migrations are schema change instructions for developers, not a download of current application records.
**Evidence / demonstration:** Show [migration folder](../../../database/migrations/) separately from [CSV report endpoint](../../../routes/web.php#L48). Do not execute migrations for the defense.

### 46. Are seeders a bulk import feature for users?
**Oral answer:** No. Seeders are setup code, not a validated user-facing upload workflow.
**Evidence / demonstration:** [seeders](../../../database/seeders/) are separate from [admin user routes](../../../routes/web.php#L108). Do not run seeders on the live database.

### 47. How does an availability check read the database?
**Oral answer:** Eloquent queries requests, blocks, equipment allocations, and inventory information to calculate availability.
**Evidence / demonstration:** [AvailabilityService::facility](../../../app/Services/AvailabilityService.php#L33) reads blocking requests and facility blocks; [equipment](../../../app/Services/AvailabilityService.php#L54) reads request items and restrictions.

### 48. Why are transactions and locks important during submission?
**Oral answer:** Two users could choose the same resource at once; a transaction and row locks let the server recheck consistent current data before writing.
**Evidence / demonstration:** [RequestController::save](../../../app/Http/Controllers/RequestController.php#L191), [RequestSubmissionService](../../../app/Services/RequestSubmissionService.php#L34), [AvailabilityService](../../../app/Services/AvailabilityService.php#L25). Do not test concurrency on the live database.

## M. Postman testing

### 49. What authentication should Postman use?
**Oral answer:** The same Laravel session as the browser, with a valid session cookie; there is no invented Bearer token.
**Evidence / demonstration:** [web auth routes](../../../routes/web.php#L40) and same-origin `fetch()` in [app.js](../../../resources/js/app.js#L445). Safest method: copy an authenticated read-only browser request as cURL, import it into Postman, and keep the cookie private.

### 50. Which read-only endpoint is easiest to demonstrate?
**Oral answer:** `GET /requests/availability/preview` with valid times and an authorized Student or Adviser session.
**Evidence / demonstration:** [route](../../../routes/web.php#L59), [query validation](../../../app/Http/Controllers/RequestAvailabilityPreviewController.php#L22). Use `kind=Facility`, `starts_at=YYYY-MM-DDTHH:mm`, `ends_at=YYYY-MM-DDTHH:mm`, and an authorized facility ID if available.

### 51. Why might Postman receive HTML instead of JSON?
**Oral answer:** A missing session can redirect to login, or a request without JSON acceptance can receive an HTML error page.
**Evidence / demonstration:** [auth group](../../../routes/web.php#L40), [app.js Accept header](../../../resources/js/app.js#L445). Check status, redirect history, `Content-Type`, and cookie before parsing JSON.

### 52. Should we send POST requests to demonstrate API access on live data?
**Oral answer:** No. Use GET endpoints for the live defense. Save creation and conflict tests for an isolated demo database.
**Evidence / demonstration:** GET availability routes in [web.php](../../../routes/web.php#L59) read data; POST user/resource/request routes at [lines 56–58](../../../routes/web.php#L56) and [110–118](../../../routes/web.php#L110) write records.

## N. Live debugging

### 53. The month calendar is empty. Where do you start?
**Oral answer:** Check the browser Network response, then confirm valid `month`, `mode`, role, and selected resource.
**Evidence / demonstration:** [app.js month fetch](../../../resources/js/app.js#L445); [month validation](../../../app/Http/Controllers/AvailabilityMonthController.php#L22). Use `php artisan route:list --path=availability` read-only if the route seems missing.

### 54. Preview shows unavailable when expected available. What do you inspect?
**Oral answer:** Look at conflict details and compare overlapping reservations, schedule blocks, restrictions, and equipment quantities.
**Evidence / demonstration:** [AvailabilityService::facility](../../../app/Services/AvailabilityService.php#L33), [equipment](../../../app/Services/AvailabilityService.php#L54). Never change production rows just to make a demo pass.

### 55. CSV did not download. What do you check?
**Oral answer:** Verify session, filter validation, HTTP status, download headers, and the route named `reports.export`.
**Evidence / demonstration:** [export link](../../../resources/views/reports/index.blade.php#L25), [export controller](../../../app/Http/Controllers/ReservationReportController.php#L27), and [filter rules](../../../app/Http/Controllers/ReservationReportController.php#L64). Inspect Network response and Laravel log without printing secrets.

### 56. An upload is rejected. What do you check?
**Oral answer:** Check request ownership and Draft status, actual file size, extension/MIME match, and content readability.
**Evidence / demonstration:** [RequestDocumentService::store](../../../app/Services/RequestDocumentService.php#L22). For signatures also check role, current password, consent, and image dimensions in [SignatureUploadRequest](../../../app/Http/Requests/SignatureUploadRequest.php#L15) and [SignatureImageService](../../../app/Services/SignatureImageService.php#L68).

## O. System limitations and difficult follow-ups

### 57. Can we claim native PDF export because the browser saves PDF?
**Oral answer:** No. Laravel sends an HTML print page; the browser creates the PDF locally.
**Evidence / demonstration:** [ReservationReportController::print](../../../app/Http/Controllers/ReservationReportController.php#L21) returns a view; [print button](../../../resources/views/reports/print.blade.php#L5) calls `window.print()`.

### 58. Can we claim direct Excel integration because CSV opens in Excel?
**Oral answer:** No. CSV interoperability is useful, but it is neither an XLSX file nor an Excel API integration.
**Evidence / demonstration:** [CSV response filename and content type](../../../app/Http/Controllers/ReservationReportController.php#L49). Open the file in a text editor to show its actual format.

### 59. Does an automated test file prove the feature works today?
**Oral answer:** No. It proves a case was written. We must run it safely against an isolated test database and record the result.
**Evidence / demonstration:** [Phase10ReportsTest](../../../tests/Feature/Phase10ReportsTest.php#L35) asserts CSV scope; [Phase6CSubmissionTest](../../../tests/Feature/Phase6CSubmissionTest.php#L127) checks downloads. Neither was executed for this reviewer.

### 60. Does a residual `Service` report choice mean Service requests are supported?
**Oral answer:** No. The current request routes create Facility and Equipment only, and a later migration removed Service request/resource support. The report option is residual code.
**Evidence / demonstration:** [request creation routes](../../../routes/web.php#L55), [Service removal migration](../../../database/migrations/2026_11_29_000008_remove_service_request_support.php#L1), and [report type option](../../../app/Services/ReservationReportService.php#L24). State the inconsistency honestly.
