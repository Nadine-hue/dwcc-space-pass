# Browser DevTools: show the real frontend–backend exchange

This is a **read-only demonstration script**, based on current source rather than a recorded authenticated browser run. Use a demo account and avoid showing cookies, personal data, passwords, or tokens on a projector. Browser tools in this audit did not establish a signed-in session.

## Request form: where JSON requests actually happen

1. Open Chrome/Edge, sign in as a verified active **Student or Adviser**, then open **New Facility Request** or **New Equipment Request**. The form in [requests/form.blade.php](../../../resources/views/requests/form.blade.php#L37) has `data-availability-url` and `data-availability-month-url` pointing to request JSON routes.
2. Press `F12` or `Ctrl+Shift+I`; choose **Network**. Select **Fetch/XHR**, enable **Preserve log** if navigating between pages, and clear previous entries. Keep **Headers**, **Preview**, and **Response** panels available.
3. Open a start/end date picker or navigate to another month. The [picker code](../../../resources/js/app.js#L434) sends `GET /requests/availability/month?month=...&mode=start|end&kind=Facility|Equipment` with selected resource, time, and quantity parameters. Inspect **Headers → General** for URL, GET method, and status; **Query String Parameters** for the actual values; **Response** for `month`, `days`, `slots`, and `suggestion_minutes`.
4. Pick a valid future date and time, facility/equipment, and quantity. The date picker may call the **preview** endpoint to check a selected slot ([app.js](../../../resources/js/app.js#L504)). When both time fields have values, the form's debounced preview calls `GET /requests/availability/preview` ([app.js](../../../resources/js/app.js#L289)). Inspect JSON `complete`, `valid`, `errors`, `facility`, and `equipment`. Changing quantity can alter the displayed available count, but the preview request asks for equipment IDs; JavaScript compares returned availability with the entered quantity ([app.js](../../../resources/js/app.js#L343)).
5. Show **Request Headers** `Accept: application/json` and same-origin cookies only in a private view; hide the cookie value from spectators. Explain that the cookie identifies the logged-in Laravel session, and the server still checks active/verified/role/policy ([web.php](../../../routes/web.php#L51)). A GET preview needs no CSRF write token. The form includes `@csrf` for its eventual POST ([requests/form.blade.php](../../../resources/views/requests/form.blade.php#L37)).

## Schedule block picker

Sign in as an authorized **COMLAB or ISSO** office user and open `/schedule`. The schedule form in [calendar.index](../../../resources/views/calendar/index.blade.php#L89) binds `GET /schedule/availability/month` and `GET /schedule/availability/preview`. Select an **owned** facility and kind (`Institutional Priority` or `Unavailable`) before expecting a request. The JavaScript intentionally shows “Choose an owned facility first” without fetching when no resource is selected ([app.js](../../../resources/js/app.js#L427)). Show the selected `resource_id` and returned facility result. This is a preview; the actual block POST revalidates inside a transaction ([CalendarController::store](../../../app/Http/Controllers/CalendarController.php#L115)).

## Campus calendar: distinguish full-page navigation

Open `/calendar`, then click **Previous**, **Next**, **Today**, **Monthly**, **Weekly**, or **Daily**, or change the facility filter. [calendar.index](../../../resources/views/calendar/index.blade.php#L20) uses links and a GET form. In Network choose **All** or **Doc**, not only Fetch/XHR. You should see `GET /calendar?view=...&date=...&resource_id=...` (or `/schedule?...`), with an **HTML** response rendered by [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L24). Do **not** claim that these links call the four JSON endpoints. Existing request, block, and unavailability events are queried on each page load and rendered by Blade ([CalendarController](../../../app/Http/Controllers/CalendarController.php#L44), [calendar.index](../../../resources/views/calendar/index.blade.php#L36)).

There is an older [requests/calendar.blade.php](../../../resources/views/requests/calendar.blade.php#L1) with client-side filter hooks in [app.js](../../../resources/js/app.js#L749). The currently registered `/calendar` route renders `calendar.index` instead. Do not use the older template as evidence of current route behavior.

## CSV and response inspection

From **Reports**, choose **Export CSV**. Use Network **All** and find `GET /reports/export`; inspect response headers `Content-Type: text/csv; charset=UTF-8` and `Content-Disposition: attachment` from [ReservationReportController::export](../../../app/Http/Controllers/ReservationReportController.php#L27). The browser may put the output in Downloads rather than displaying it in Preview. CSV is not a JSON endpoint. Use approved demo rows only.

| What the Network panel shows | Interpretation |
| --- | --- |
| `200` + JSON `valid:false` or `facility.available:false` | Query was handled; proposed time/resource was not suitable. |
| `401` JSON or `302` login redirect | Session missing or expired; `Accept` changes JSON-vs-HTML behavior. |
| `403` | Role or resource policy denies this action. |
| `422` with `errors` | Query failed server validation. |
| `404` | Wrong path or missing record/resource. |
| `429` | Throttled; wait, do not spam the endpoint. |
| `500` | Server error; inspect sanitized Laravel log and code privately. |

If Fetch/XHR remains empty, first confirm that you are using the **picker** in the active request/schedule form and that you selected enough inputs to cause a fetch. Opening `/calendar` or clicking its Previous/Next links creates document requests. If an availability response appears as HTML, check the `Accept` header, login state, and whether the request was redirected. If the calendar is empty, check the selected date/resource filter and source queries before treating it as a JavaScript fault. The relevant fetch behavior is in [app.js](../../../resources/js/app.js#L445); the server-rendered event query is in [CalendarController::index](../../../app/Http/Controllers/CalendarController.php#L44).
