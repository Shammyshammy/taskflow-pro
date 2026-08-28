PROMPT — Replicate "Tokenized Real Estate Investment" Feature
Implement a tokenized real-estate investment module in this Laravel project. Reuse this project's existing UI patterns, wallet/balance column, notification service, transaction logging, and cron infrastructure. Below is the complete behavioral spec; adapt naming only where necessary to match local conventions.

1. Database
Table real_estate_properties

id (bigIncrements)
name string(255), location string(255), description text nullable
image string nullable (main hero path)
images json nullable — array of {label, url} (gallery / room photos)
features json nullable — array of short strings (e.g. "3 beds", "2 baths")
property_value string nullable (display only, e.g. "$2,400,000")
roi_percentage decimal(5,2) default 0 (annual APY shown to user)
total_tokens unsignedInt default 0, tokens_sold unsignedInt default 0
token_price decimal(15,2) default 0
min_investment decimal(15,2), max_investment decimal(15,2)
increment_interval string default 'Daily' — one of Hourly|Daily|Weekly|Monthly
increment_type string default 'Percentage' — Percentage or Fixed
increment_amount decimal(10,4) default 0 (used by ROI cron, not the APY shown)
expiration_days unsignedInt default 365
tag string nullable — HOT|NEW|TOP
status string default 'active' — active|inactive
timestamps
Table real_estate_investments

id (bigIncrements)
user_id FK users.id cascade, property_id FK real_estate_properties.id cascade
amount decimal(15,2), tokens unsignedInt, profit_earned decimal(15,2) default 0
status string default 'active' — active|expired|cancelled
activated_at, expire_date, last_growth timestamps nullable
timestamps
2. Models
RealEstateProperty — fillable all above; cast images/features to array, numeric fields to float/int. Relations: hasMany(RealEstateInvestment, 'property_id'). Scope active(). Accessor available_tokens = max(0, total_tokens - tokens_sold).

RealEstateInvestment — fillable all above; cast amounts to float, dates to datetime. Relations: belongsTo(RealEstateProperty,'property_id'), belongsTo(User). Scope active().

3. Routes
User (under existing auth + verified + KYC + module-gate middleware, gate key real_estate):

GET /real-estate → list active properties (name realestate)
GET /my-real-estate → user's investments (name myrealestate)
POST /real-estate/invest → create investment (name realestate.invest)
GET /real-estate/cancel/{id} → cancel active investment (name realestate.cancel)
Admin (under admin guard + 2FA), prefix /admin/real-estate, name admin.realestate.:

GET / index, GET /create, POST / store
GET /investments all investments across properties (with filters)
GET /{id}/edit, POST /{id} update, GET /{id}/delete destroy
4. Controllers — Business Logic
Admin store/update validation
name, location required strings; image required image ≤5MB (nullable on update); room_images.* nullable images; property_value string; roi_percentage numeric 0–999; total_tokens int ≥1; token_price, min_investment, max_investment, increment_amount numeric ≥0; increment_interval in Daily|Weekly|Monthly|Hourly; increment_type in Percentage|Fixed; expiration_days int ≥1; tag in HOT|NEW|TOP (nullable); status in active|inactive; features.* nullable strings ≤100. Persist main image to storage/real-estate/, gallery to storage/real-estate/rooms/ as [{label,url}]. Strip empty feature entries.

Admin destroy
Wrap in transaction. Find all active investments for the property; for each: refund amount to user.account_bal (or wallet equivalent), log a transaction of type "Real Estate Capital Returned", mark investment cancelled. Delete main + gallery files from storage, then delete property. Redirect with success.

Admin investments index
Eager-load property + user. Filter by status and property_id query params. Paginate 25. Compute stats: total, active, expired, sum(profit_earned).

User invest(Request) — DB transaction
Validate property_id exists, amount numeric ≥1.
Load active property; verify amount within [min_investment, max_investment].
Lock user row; verify account_bal >= amount.
tokens = floor(amount / token_price) (guard against zero token_price).
Verify (total_tokens - tokens_sold) >= tokens.
user.account_bal -= amount; property.tokens_sold += tokens.
Create investment: status=active, activated_at=now, expire_date=now+expiration_days, last_growth=now, profit_earned=0.
Log transaction type "Real Estate Investment" (fields: user, plan=property.name, amount, type).
Notify user via the project's NotificationService (title "Real Estate Investment", link to myrealestate).
Email admin (use existing NewNotification mail or equivalent).
Redirect to myrealestate with success.
User cancel($id)
Find investment owned by auth user and status=active. Mark cancelled. Refund amount to user. Decrement property.tokens_sold by tokens. Log transaction "Real Estate Capital Returned". Notify user + email.

View controllers
realEstate() → pass active properties (latest) + myInvestmentsCount for the auth user.
myRealEstate() → user's investments with property; pass totalInvested, totalProfit, activeCount.
5. ROI Accrual (cron)
Add a method invoked from the existing cron entry point (the project's /allcron or scheduler). Recommended hourly trigger to support all interval types.

For each active investment with valid property + user:

If last_growth null → set to activated_at.
Compute nextDrop from last_growth based on increment_interval:
Hourly → +60 min, Daily → +24 hr, Weekly → +7 d, Monthly → +30 d.
Compute increment:
Percentage: amount * increment_amount / 100
Fixed: increment_amount
isActive = now <= expire_date; isExpired = now > expire_date.
If isActive AND user trade-mode is on (use project's user flag) AND (weekday OR weekend-trading setting on) AND now >= last_growth:
Increment user.roi and user.account_bal by increment.
Update investment: last_growth = nextDrop, profit_earned += increment.
Log transaction type "Real Estate ROI". Notify user.
If weekend & weekend trading off → just advance last_growth = nextDrop (no payout).
If isExpired:
If settings flag return_capital is on → refund amount to user + log "Real Estate Capital Returned".
Mark status = expired. Notify user (matured).
6. Settings / Feature Flag
Add real_estate boolean to the project's modules settings JSON. Gate all user routes with the project's existing module-check middleware so the feature can be toggled by admin without touching routes.

7. Views (apply this project's UI system — do not copy the source project's markup)
Render the following screens using the host project's design system, components, theme tokens, partials (page header, ticker, nav, stat cards, alerts), and currency formatting helper.

User – Properties list (/real-estate): cards showing image, optional HOT/NEW/TOP badge, photo count, name, location, short description, features, property value, ROI%, available tokens. Tap card → details/gallery sheet. From details → invest sheet.
User – Invest sheet/modal: property summary, user balance, amount input with min/max constraints, quick preset buttons, live token estimate floor(amount/token_price), submit posts to realestate.invest.
User – My Investments (/my-real-estate): three stat cards (total invested, total profit, active count), list of investments with status badge, invested/profit/tokens stats, progress bar (elapsed vs total days) for active items, started/expires dates, cancel button for active.
Admin – Index: stats (total/active/inactive properties, active investor count), grid of property cards, Add/Edit/Delete/Investments buttons.
Admin – Create/Edit: full form covering every field in §1, multi-image gallery upload with per-image labels, repeating features inputs.
Admin – Investments: filter by status & property, paginated table with user, property, amount, profit, status, dates.
8. Currency & Transactions
Use this project's currency formatter (e.g. @money directive or CurrencyHelper). All money movements MUST also create a row in this project's transaction/ledger table with one of these type values: Real Estate Investment, Real Estate ROI, Real Estate Capital Returned.

9. Notifications
Fire user notifications on: invest, ROI credit, expiry/maturity, cancellation. Email admin on invest and user on cancellation, reusing existing notification + mail classes.

10. Checklist
 Migrations for both tables
 Models with casts/relations/scopes
 Admin controller + routes + views (CRUD + investments index + refund-on-delete)
 User controller + routes + views (browse, invest, my investments, cancel)
 ROI cron method wired into existing scheduler
 Module flag + middleware gate
 Notification + transaction logging integrated
 Manual test: create property → invest → wait cron tick → verify ROI credit → cancel → verify refund → re-invest → let expire → verify expiry behavior
Plan saved to session memory. Let me know if you want me to tighten the spec, add SQL excerpts, or split it into admin-only / user-only prompts.

