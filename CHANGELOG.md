# [7.1.0](https://github.com/daveroverts/bmac/compare/v7.0.0...v7.1.0) (2027-01-02)


### Bug Fixes

* **bookings:** require start, end and separation for bulk slots ([f698196](https://github.com/daveroverts/bmac/commit/f698196b32abf9aa973a55e22de02dd21f909e98))


### Features

* **bookings:** support decimal separation and slots per hour ([a7d12cb](https://github.com/daveroverts/bmac/commit/a7d12cb12ec4adc48c5445f05c5aa576834ccd47))

# [7.0.0](https://github.com/daveroverts/bmac/compare/v6.2.2...v7.0.0) (2027-01-01)


### Build System

* **deps:** require PHP 8.5 ([65d5dee](https://github.com/daveroverts/bmac/commit/65d5deed1c5043a19072322f8aac4a3e8d0cb194))
* **deps:** upgrade spatie/laravel-activitylog to v5 ([fc3cc58](https://github.com/daveroverts/bmac/commit/fc3cc5881d0924f2a6a604b1c1f621d66055d02c))
* require Node 24 ([1f200e4](https://github.com/daveroverts/bmac/commit/1f200e4ddc341e6019c1ef9c5bb398c0166a1319))


### Code Refactoring

* **config:** remove the fallbacks for old .env names ([cf69bc1](https://github.com/daveroverts/bmac/commit/cf69bc1115dce2d0282f528c447a9aef453a41ba))


### Features

* **activitylog:** record what changed and show booking and event history ([b6e510b](https://github.com/daveroverts/bmac/commit/b6e510b846484b57183f51561eb4b7719ca81cdc))
* **api:** remove the deprecated unversioned routes ([759871a](https://github.com/daveroverts/bmac/commit/759871a3e4b0ba4472533b16efe7a5f9e49007d6))


### BREAKING CHANGES

* **config:** CACHE_DRIVER, QUEUE_DRIVER, BROADCAST_DRIVER, DATABASE_URL and MAIL_ENCRYPTION are no longer read. Use CACHE_STORE, QUEUE_CONNECTION, BROADCAST_CONNECTION, DB_URL and MAIL_SCHEME.

Co-Authored-By: Claude Opus 5.6 <noreply@anthropic.com>
* **api:** The unversioned API routes (/api/events, /api/bookings and /api/airports) are removed. Use /api/v1 instead.

Co-Authored-By: Claude Opus 5.6 <noreply@anthropic.com>
* **deps:** Run the migrations after upgrading. ACTIVITY_LOGGER_DB_CONNECTION is no longer supported.
* Node 22 is no longer supported. Node 24 or higher is required.

Co-Authored-By: Claude Opus 5.6 <noreply@anthropic.com>
* **deps:** PHP 8.3 and 8.4 are no longer supported. PHP 8.5 or higher is required.

Co-Authored-By: Claude Opus 5.6 <noreply@anthropic.com>

## [6.2.2](https://github.com/daveroverts/bmac/compare/v6.2.1...v6.2.2) (2026-12-31)


### Bug Fixes

* **api:** return 404 for bookings of offline events ([0693bf4](https://github.com/daveroverts/bmac/commit/0693bf4f421046d8a3301e0135722e6a820efbae))
* check that bookings have opened when reserving after login ([4a4f86d](https://github.com/daveroverts/bmac/commit/4a4f86d8b118c96160493b38ce0f1f2f5c6042c9))
* do not delete airports that are used by an event ([03d1789](https://github.com/daveroverts/bmac/commit/03d1789c5d4cce4b229eb1ab6fc466246b83272a))
* **import:** validate airports and FL, and import all rows or none ([3e291e6](https://github.com/daveroverts/bmac/commit/3e291e6854435828c7c31533bb20cd3821be4e07))

## [6.2.1](https://github.com/daveroverts/bmac/compare/v6.2.0...v6.2.1) (2026-11-16)


### Bug Fixes

* **admin:** assign flight levels in a fixed booking order ([e90425c](https://github.com/daveroverts/bmac/commit/e90425ca11b3dc5b58be256345c78deca72dabfe))


### Performance Improvements

* **build:** tighten PurgeCSS safelist ([b96b4a3](https://github.com/daveroverts/bmac/commit/b96b4a3b6e418d25fc158c1b9becc17f8d009f8a))

# [6.2.0](https://github.com/daveroverts/bmac/compare/v6.1.0...v6.2.0) (2026-11-03)


### Bug Fixes

* **admin:** correct event link edit breadcrumb label ([62111bd](https://github.com/daveroverts/bmac/commit/62111bd5394f5a0a88a49ae209e2b4b2b08e409e))
* **admin:** keep user data out of test email queue payload ([c722b18](https://github.com/daveroverts/bmac/commit/c722b187f6848dd6026a6b1c3f88aeb44221fa40))


### Features

* **admin:** add bookings page with bulk actions ([e2e8bca](https://github.com/daveroverts/bmac/commit/e2e8bcaf39c777b9b1b6a3b2759ec7b3dc83525e)), closes [#914](https://github.com/daveroverts/bmac/issues/914)

# [6.1.0](https://github.com/daveroverts/bmac/compare/v6.0.0...v6.1.0) (2026-11-01)


### Bug Fixes

* **booking:** place CTOT and ETA after midnight on the correct day ([f2ebe16](https://github.com/daveroverts/bmac/commit/f2ebe16f26318faacedaf327902da3d100b2cb29))


### Features

* **admin:** make events overview searchable and filterable ([51f0475](https://github.com/daveroverts/bmac/commit/51f04757153729770b0dd0384c0b0536eb681c3c))
* **export:** add VATCAN slot export as CSV and JSON ([471baab](https://github.com/daveroverts/bmac/commit/471baabe00a1ffa398b5d3fe54ba3172eb28ac37)), closes [#1022](https://github.com/daveroverts/bmac/issues/1022)
* **export:** remove vacc export option ([c3fa4d2](https://github.com/daveroverts/bmac/commit/c3fa4d26d21bcbd1d6c812f5822ffdff8936cb6f)), closes [#1023](https://github.com/daveroverts/bmac/issues/1023)

# [6.0.0](https://github.com/daveroverts/bmac/compare/v5.4.0...v6.0.0) (2026-11-01)


### Features

* **deps:** upgrade to Laravel 13 ([b880aef](https://github.com/daveroverts/bmac/commit/b880aef3c7bd4d9b4c62e7cf5d4140310f51b392))
* **npm:** add support for node 26, drop node 20 ([2bf7adb](https://github.com/daveroverts/bmac/commit/2bf7adb5c7b6b021517b28fbdabb33eb82f2c173))


### BREAKING CHANGES

* **npm:** Drop support for node 20

# [5.4.0](https://github.com/daveroverts/bmac/compare/v5.3.1...v5.4.0) (2026-10-31)


### Bug Fixes

* **booking:** block manual slot creation for Multi flights events ([bad46dd](https://github.com/daveroverts/bmac/commit/bad46dd238f1de8642168bca6c3e081e0af438bd))
* **booking:** prefill arrival airport on admin create form ([c156879](https://github.com/daveroverts/bmac/commit/c156879975a63aa134a3a24ed323a9edb4d89cbf))
* **import:** scope route assign to the selected event ([668b8d7](https://github.com/daveroverts/bmac/commit/668b8d783f6316b53848d6b12dac8f77d8be0e71))
* **mail:** show correct old values in booking changed email ([1bcd684](https://github.com/daveroverts/bmac/commit/1bcd6848eb35ef5df522adf633b50a3ecf666e3e))


### Features

* **selcal:** support SELCAL 32 codes with digits ([2388571](https://github.com/daveroverts/bmac/commit/238857191c17c8793ee0c76e583676553849e3c6)), closes [#1048](https://github.com/daveroverts/bmac/issues/1048)

## [5.3.1](https://github.com/daveroverts/bmac/compare/v5.3.0...v5.3.1) (2026-10-07)


### Bug Fixes

* **api:** enable throttle:api middleware on api route group ([6ae2959](https://github.com/daveroverts/bmac/commit/6ae29591a195b3a3a9244e6f57210ccca918605f))
* **events:** avoid serializing full request into EventBulkEmail job ([d56f1ba](https://github.com/daveroverts/bmac/commit/d56f1ba8c54d165632e646d2c646acf29bbff9f5))
* **events:** prevent offline events from leaking through web and API ([ec51fe8](https://github.com/daveroverts/bmac/commit/ec51fe81111908385c6edb261e8b66f2e6151ec0))
* **security:** stop storing OAuth access/refresh tokens on users ([6729c5f](https://github.com/daveroverts/bmac/commit/6729c5f68c911f43b2ad2eabf98568fa37e0afc2))


### Performance Improvements

* **api:** count bookings via withCount instead of loading all rows ([640edb4](https://github.com/daveroverts/bmac/commit/640edb404f861fe3149adcc92a80ee65794ac289))
* **assets:** import only used Font Awesome icons ([fbdd679](https://github.com/daveroverts/bmac/commit/fbdd6793629e660b015b61363923aed70d8ae7b5))
* **assets:** self-host Lato font, drop dead Raleway import ([fdab5f2](https://github.com/daveroverts/bmac/commit/fdab5f25b91692272f6613e7addbd06be84bfc4c))

# [5.3.0](https://github.com/daveroverts/bmac/compare/v5.2.0...v5.3.0) (2026-07-12)


### Features

* add PHP 8.5 support ([f356ebc](https://github.com/daveroverts/bmac/commit/f356ebcbd7901cdd713288529ab87a584d3bbaa3))

# [5.2.0](https://github.com/daveroverts/bmac/compare/v5.1.2...v5.2.0) (2026-07-05)


### Bug Fixes

* support time parsing for CSV booking imports ([1424044](https://github.com/daveroverts/bmac/commit/1424044a5b6ea20353648690d83f8974ac7b6e66)), closes [#1019](https://github.com/daveroverts/bmac/issues/1019)


### Features

* **airports:** add live search to admin overview ([6261f9d](https://github.com/daveroverts/bmac/commit/6261f9dcc71339b2ed407f06d10e0c5f0b4cd9da)), closes [#855](https://github.com/daveroverts/bmac/issues/855)
* **bookings:** split is_editable into callsign and actype flags ([cc17af7](https://github.com/daveroverts/bmac/commit/cc17af768f9c8dcfa973640be96bd046543539b5)), closes [#836](https://github.com/daveroverts/bmac/issues/836)
* **events:** link datetime pickers in admin form ([c8430d2](https://github.com/daveroverts/bmac/commit/c8430d27f9ac58fdabb4e3636b3344f909b63ebb))
* **import:** add review layer for flight imports ([99dbce0](https://github.com/daveroverts/bmac/commit/99dbce0afe4acb71175414d744d2fde90ab727b8))
* **import:** auto-add missing airports on demand ([fb5fd0d](https://github.com/daveroverts/bmac/commit/fb5fd0d9a0975d1ce0a9baaa4c976145f83c36b8)), closes [#400](https://github.com/daveroverts/bmac/issues/400)


### Performance Improvements

* **airports:** replace bulk airport selects with searchable AJAX dropdown ([77b9ed1](https://github.com/daveroverts/bmac/commit/77b9ed11127d0456b01255383fd65798673dadda))

## [5.1.2](https://github.com/daveroverts/bmac/compare/v5.1.1...v5.1.2) (2026-05-16)


### Bug Fixes

* pre-fill image_url on event edit form ([b197305](https://github.com/daveroverts/bmac/commit/b197305cb3471ffb026cbb3c531cc89eacec2a61)), closes [#1003](https://github.com/daveroverts/bmac/issues/1003)
* pre-fill remaining form inputs on edit views ([0d30944](https://github.com/daveroverts/bmac/commit/0d30944dc551744f0aaa54305db0e593d6a71f8d))

## [5.1.1](https://github.com/daveroverts/bmac/compare/v5.1.0...v5.1.1) (2026-03-15)


### Bug Fixes

* **booking:** remove non-existent column cast from Booking model ([cd09450](https://github.com/daveroverts/bmac/commit/cd09450897f4a5641d6d67ed691b0b1e722c92a8))
* correct broken validation rule syntax in Form Requests ([ad605d7](https://github.com/daveroverts/bmac/commit/ad605d7e0d4f9b4a4884a359f4b02fe3c686c6c5))
* correct Eloquent relationship types in various models ([ad3ebda](https://github.com/daveroverts/bmac/commit/ad3ebdab3f87ca1515f1f5874541e4d5d9c491bc))
* enable SoftDeletes on AirportLink model to match database schema ([e720d45](https://github.com/daveroverts/bmac/commit/e720d45a4caf059f1c1cfc82dfe11ccdff80daf7))
* resolve N+1 query issues in BookingsExport and BookingController ([f707642](https://github.com/daveroverts/bmac/commit/f70764284419ef460792463cd82000f084107d70))
* **security:** add Form Request validation for sendFinal endpoint ([df1711f](https://github.com/daveroverts/bmac/commit/df1711fad8a898ecd6dc34faec0332b8bd296c08))
* use size rule and add unique validation to UpdateAirport request ([8c4289f](https://github.com/daveroverts/bmac/commit/8c4289fc71a6428b2dede7a6c3a32154bd42acd8))


### Performance Improvements

* fix navbar N+1 queries and add caching for reference data ([5243478](https://github.com/daveroverts/bmac/commit/52434781fc4313345c06fea59158c1462ce9d0fd))
* use withCount() for airport index and pre-load airports in imports ([5ffd6a9](https://github.com/daveroverts/bmac/commit/5ffd6a92b830532c6e9c728424923d3380213663))

# [5.1.0](https://github.com/daveroverts/bmac/compare/v5.0.0...v5.1.0) (2026-02-25)


### Bug Fixes

* always clear SELCAL on booking cancellation regardless of is_editable ([0214807](https://github.com/daveroverts/bmac/commit/02148079bf1b17f4b743151ef77a79e9a184df85))
* **api:** add eager loading to byEvent and show booking endpoints ([f256ac8](https://github.com/daveroverts/bmac/commit/f256ac8249d0250a2edd393c2e3e5a275e94be54))
* **api:** clamp limit on legacy events/upcoming route to 1–50 ([8a38729](https://github.com/daveroverts/bmac/commit/8a387290ef8b7ba49715b52b837111e7f5801dc3))
* **api:** clamp upcoming events limit to 1–50 ([9e4ffb8](https://github.com/daveroverts/bmac/commit/9e4ffb82642c51647169e7e28c0595c368823153))
* **api:** correct available_bookings_count to count only unassigned slots ([5da5344](https://github.com/daveroverts/bmac/commit/5da53442c327724025a0b92f19a05dfb5a567795))
* **api:** eager load event relations to prevent N+1 queries ([29ffc76](https://github.com/daveroverts/bmac/commit/29ffc7651925e1cbc79ce2e9adccdc79ec532a4b))
* **api:** use query builder instead of collection filter in byEvent API endpoint ([cd089b6](https://github.com/daveroverts/bmac/commit/cd089b654fc5cfe5af76d3ea39ab38924c0a9e05))
* **blade:** replace loose == with strict === for enum comparisons in views ([2c7bcff](https://github.com/daveroverts/bmac/commit/2c7bcffb53d4a835df74289b0c41ea5db4b7a9ae))
* **BookingAdminController:** use findOrFail and exists in store method ([e3f8b64](https://github.com/daveroverts/bmac/commit/e3f8b646bf49ec66bff1ece786e56d6ddc959456))
* **BookingAutoAssignController:** fix N+1, add transaction, and simplify status filter ([d6185a3](https://github.com/daveroverts/bmac/commit/d6185a342bbc6afc72ac00a3944970f2b2345843))
* **ci:** remove unnecessary systemctl start for MySQL ([2ba4130](https://github.com/daveroverts/bmac/commit/2ba4130f5c465a053206979012252c9a73be4743))
* **ci:** rename deprecated BROADCAST_DRIVER to BROADCAST_CONNECTION ([af1a095](https://github.com/daveroverts/bmac/commit/af1a09542d583e9c94c6b3030cdc04df163d79f8))
* **ci:** wire up stability matrix to composer-install ([5e80a1c](https://github.com/daveroverts/bmac/commit/5e80a1cf2f15fc9a89565abf444e8e2152821f85))
* correct skip-count variable and typo in sendFinal flash message ([e105328](https://github.com/daveroverts/bmac/commit/e1053285140b74f5616a19ea80ef679c76596778))
* enforce view authorization on booking show endpoint ([1ea0ea0](https://github.com/daveroverts/bmac/commit/1ea0ea03440b6de6c2b903fc766617837801a5fa))
* **EventEmailController:** guard sendFinal testmode against empty bookings collection ([dca7cf8](https://github.com/daveroverts/bmac/commit/dca7cf867af9edf14ec09951979d5c9505a2665e))
* fix ValidSelcal uniqueness exclusion and add regex anchors ([5ba01cf](https://github.com/daveroverts/bmac/commit/5ba01cf109f21932f1c556a8da830d9e4abaa53b))
* guard Booking route binding against invalid UUID syntax for PostgreSQL ([325ca6a](https://github.com/daveroverts/bmac/commit/325ca6ad7a5672cac925ee2c4d0d62b583e55582))
* **LoginController:** wrap error flash messages in __() for i18n ([8b45912](https://github.com/daveroverts/bmac/commit/8b4591287923ac33bc358580a00c117afc05d998))
* **navbar:** show fallback label when booking callsign is empty ([229c6dc](https://github.com/daveroverts/bmac/commit/229c6dca697596db2b892f198be40fc03e25b56e))
* pass Model class instead of Policy class to authorizeResource() ([97eced6](https://github.com/daveroverts/bmac/commit/97eced6d0d1e1437ff2ac333e2912843023a02fe))
* remove duplicate bookings.edit route definition ([891d834](https://github.com/daveroverts/bmac/commit/891d83494e917b3b9b83b6e794fbc04cc33a8db0))
* replace manual auth check with policy in BookingController::update ([7f2e20a](https://github.com/daveroverts/bmac/commit/7f2e20ac922f43f2c28bfca3acdb414b815259b6))
* replace manual auth check with policy in BookingController::update ([25f5a02](https://github.com/daveroverts/bmac/commit/25f5a021d78b22ca6cdfe8c8c4e1497fcb03a0ff))
* **routes:** apply auth middleware to all booking resource routes ([8ebdbcf](https://github.com/daveroverts/bmac/commit/8ebdbcfca1b7c58c47831872db5a3dc9b4fd032a))
* use atomic WHERE status=UNASSIGNED update to prevent double-reservation race condition ([ed39408](https://github.com/daveroverts/bmac/commit/ed394089bcd8ac41ad5e84c6f25429bc128b2389))
* wrap all flashMessage() titles and messages in __() for i18n consistency ([bdcb717](https://github.com/daveroverts/bmac/commit/bdcb7175ec53837df60c513bac8b3b1cd3ea354b))


### Features

* **api:** add API documentation using Scramble API ([441889a](https://github.com/daveroverts/bmac/commit/441889a9fbc3adc48e6fd4c770e820c93d977b39))
* **api:** add versioned API v1 controllers with deprecation headers on legacy routes ([af747c9](https://github.com/daveroverts/bmac/commit/af747c9e78697eacd62ceb191948b221177e3542))
* improve SELCAL validation with dedicated rule and reusable component ([5ce5e72](https://github.com/daveroverts/bmac/commit/5ce5e72ba336047900d88e91a5476b5005ac7e7c))


### Performance Improvements

* **ci:** reduce redundant matrix jobs and limit coverage runs ([9d5adca](https://github.com/daveroverts/bmac/commit/9d5adca36978910a8f5d439b920a6e105ae2fc71))

# [5.0.0](https://github.com/daveroverts/bmac/compare/v4.1.4...v5.0.0) (2026-02-09)


### Bug Fixes

* add help text to airport/event link that name is optional ([23f4b9c](https://github.com/daveroverts/bmac/commit/23f4b9c2d43506ee26959ef672c42846f4ffc922))
* add laravel-boost ([ebe3d81](https://github.com/daveroverts/bmac/commit/ebe3d8197dcf914850e561602f957a41d26db199))
* change logout to a post route ([a10cdad](https://github.com/daveroverts/bmac/commit/a10cdad21359d738c4a9c4734e8550d5df9b9044))
* fix Airport full_name attribute not listening to preference ([1e5cf50](https://github.com/daveroverts/bmac/commit/1e5cf50d24c63a4f6ce8f716ad190e499b05413f))
* **npm:** drop support for node 16 and node 18 ([bde6667](https://github.com/daveroverts/bmac/commit/bde666776394484df0d78bff555f8b9c561a9eca))
* regenerate lock for to support php 8.3 again, and drop 8.2 ([e45494d](https://github.com/daveroverts/bmac/commit/e45494dfacbcc15986e58574ceefc634a94d073e))
* replace form components with own components ([f7d7c65](https://github.com/daveroverts/bmac/commit/f7d7c65e356955c12ec84145e5d9cf0dec2a1dd2)), closes [#783](https://github.com/daveroverts/bmac/issues/783)
* replace strval with string casting ([52c86a0](https://github.com/daveroverts/bmac/commit/52c86a0339761529eb7736585ff46d2957d186cf))


### Features

* add helper text for callsign and aircraft ([2f8428b](https://github.com/daveroverts/bmac/commit/2f8428bc0ab29695de6a7966db35daecd533d758)), closes [#945](https://github.com/daveroverts/bmac/issues/945)
* **deps:** upgrade to livewire 3 ([e0448fd](https://github.com/daveroverts/bmac/commit/e0448fd1b9dcb45a7d797140cfb8533f26d7eccc)), closes [#239](https://github.com/daveroverts/bmac/issues/239)
* migrate to Laravel 11 application structure ([6953da8](https://github.com/daveroverts/bmac/commit/6953da8d1eb9359bf0a98ac20ca98922debfe860))
* migrate to vite ([942c02a](https://github.com/daveroverts/bmac/commit/942c02a7f13cdd06ebf80c612b34f705c65771ac))
* upgrade to laravel 11 ([2856af8](https://github.com/daveroverts/bmac/commit/2856af832c98684d8f766983b16cc09b7c9fcdf1))
* upgrade to laravel 12 ([414a66a](https://github.com/daveroverts/bmac/commit/414a66a63f74c9532130d759dab8d207dd17ba19))


### BREAKING CHANGES

* **npm:** Drop support for node 16 and node 18
* Drop support for php 8.2

# [5.0.0-beta.1](https://github.com/daveroverts/bmac/compare/v4.2.0-beta.1...v5.0.0-beta.1) (2026-02-09)


### Bug Fixes

* add laravel-boost ([ebe3d81](https://github.com/daveroverts/bmac/commit/ebe3d8197dcf914850e561602f957a41d26db199))
* **npm:** drop support for node 16 and node 18 ([bde6667](https://github.com/daveroverts/bmac/commit/bde666776394484df0d78bff555f8b9c561a9eca))
* regenerate lock for to support php 8.3 again, and drop 8.2 ([e45494d](https://github.com/daveroverts/bmac/commit/e45494dfacbcc15986e58574ceefc634a94d073e))


### Features

* migrate to Laravel 11 application structure ([6953da8](https://github.com/daveroverts/bmac/commit/6953da8d1eb9359bf0a98ac20ca98922debfe860))
* migrate to vite ([942c02a](https://github.com/daveroverts/bmac/commit/942c02a7f13cdd06ebf80c612b34f705c65771ac))
* upgrade to laravel 11 ([2856af8](https://github.com/daveroverts/bmac/commit/2856af832c98684d8f766983b16cc09b7c9fcdf1))
* upgrade to laravel 12 ([414a66a](https://github.com/daveroverts/bmac/commit/414a66a63f74c9532130d759dab8d207dd17ba19))


### BREAKING CHANGES

* **npm:** Drop support for node 16 and node 18
* Drop support for php 8.2

# [4.2.0-beta.1](https://github.com/daveroverts/bmac/compare/v4.1.5-beta.1...v4.2.0-beta.1) (2025-02-25)


### Bug Fixes

* replace strval with string casting ([52c86a0](https://github.com/daveroverts/bmac/commit/52c86a0339761529eb7736585ff46d2957d186cf))


### Features

* add helper text for callsign and aircraft ([2f8428b](https://github.com/daveroverts/bmac/commit/2f8428bc0ab29695de6a7966db35daecd533d758)), closes [#945](https://github.com/daveroverts/bmac/issues/945)
* **deps:** upgrade to livewire 3 ([e0448fd](https://github.com/daveroverts/bmac/commit/e0448fd1b9dcb45a7d797140cfb8533f26d7eccc)), closes [#239](https://github.com/daveroverts/bmac/issues/239)

## [4.1.5-beta.1](https://github.com/daveroverts/bmac/compare/v4.1.4...v4.1.5-beta.1) (2025-02-22)


### Bug Fixes

* add help text to airport/event link that name is optional ([23f4b9c](https://github.com/daveroverts/bmac/commit/23f4b9c2d43506ee26959ef672c42846f4ffc922))
* change logout to a post route ([a10cdad](https://github.com/daveroverts/bmac/commit/a10cdad21359d738c4a9c4734e8550d5df9b9044))
* fix Airport full_name attribute not listening to preference ([1e5cf50](https://github.com/daveroverts/bmac/commit/1e5cf50d24c63a4f6ce8f716ad190e499b05413f))
* replace form components with own components ([f7d7c65](https://github.com/daveroverts/bmac/commit/f7d7c65e356955c12ec84145e5d9cf0dec2a1dd2)), closes [#783](https://github.com/daveroverts/bmac/issues/783)

## [4.1.4](https://github.com/daveroverts/bmac/compare/v4.1.3...v4.1.4) (2024-10-20)


### Bug Fixes

* **deps:** Update livewire/livewire version to 2.12.8 or greater ([baf0897](https://github.com/daveroverts/bmac/commit/baf089734d9aaa386a2b833216859de136bad7e1))
* **deps:** Update tinymce to version 7.4.1 ([5049c9a](https://github.com/daveroverts/bmac/commit/5049c9a8ac130d241422d69f74441a0edf303dc1))

## [4.1.3](https://github.com/daveroverts/bmac/compare/v4.1.2...v4.1.3) (2024-06-06)


### Bug Fixes

* **BookingAdminController:** fix for time values not rendering in the edit form ([a60db70](https://github.com/daveroverts/bmac/commit/a60db703a0e418977f887ca6047167ba09300b94)), closes [#852](https://github.com/daveroverts/bmac/issues/852)
* **BookingAdminController:** remove time values if it really was removed ([d4e55c9](https://github.com/daveroverts/bmac/commit/d4e55c970472c762107e6226234289111d5c45f6))
* fix even more issues after moving to native enums ([0dbba90](https://github.com/daveroverts/bmac/commit/0dbba90c7de1a9ab7ddc8d93da2c7d5267cd0dce)), closes [#853](https://github.com/daveroverts/bmac/issues/853) [#854](https://github.com/daveroverts/bmac/issues/854)

## [4.1.2](https://github.com/daveroverts/bmac/compare/v4.1.1...v4.1.2) (2024-03-14)


### Bug Fixes

* fix for enums not properly working after ([ed30828](https://github.com/daveroverts/bmac/commit/ed30828f91fd4a15919e04e0a0cdc7b90dcd3e57)), closes [#799](https://github.com/daveroverts/bmac/issues/799)

## [4.1.1](https://github.com/daveroverts/bmac/compare/v4.1.0...v4.1.1) (2024-02-10)


### Bug Fixes

* bump laravel/sail to use php 8.3 ([e89a9a6](https://github.com/daveroverts/bmac/commit/e89a9a61fc8239a149c130c6f12ea8548f34f4cc))

# [4.1.0](https://github.com/daveroverts/bmac/compare/v4.0.0...v4.1.0) (2024-02-06)


### Features

* convert enums to native enums ([0b322d5](https://github.com/daveroverts/bmac/commit/0b322d5d62d09d1ae1827145817c0370c19be418))

# [4.0.0](https://github.com/daveroverts/bmac/compare/v3.2.0...v4.0.0) (2024-02-06)


### Bug Fixes

* **php:** drop php 8.1 support ([bdf35df](https://github.com/daveroverts/bmac/commit/bdf35df7541ba966dba1e47d1f222cba8b0ba676))


### BREAKING CHANGES

* **php:** Drop support for php 8.1

# [3.2.0](https://github.com/daveroverts/bmac/compare/v3.1.0...v3.2.0) (2023-09-28)


### Bug Fixes

* **console:** Fix for activity-log not cleaning up every day ([7de6dd1](https://github.com/daveroverts/bmac/commit/7de6dd118fdaa8e8ba0497cb2fdc3c47302dd53b))


### Features

* **oauth:** add support for custom scopes ([#730](https://github.com/daveroverts/bmac/issues/730)) ([e2a9cb0](https://github.com/daveroverts/bmac/commit/e2a9cb05d95365da4ab627de6f7ce88f7c55bae5))

# [3.1.0](https://github.com/daveroverts/bmac/compare/v3.0.1...v3.1.0) (2023-09-07)


### Features

* update to laravel 10 ([63fcc43](https://github.com/daveroverts/bmac/commit/63fcc431ce7036a100901306ccbd4c04f8abeac8))

## [3.0.1](https://github.com/daveroverts/bmac/compare/v3.0.0...v3.0.1) (2023-07-24)


### Bug Fixes

* remove bors ([eacdd9e](https://github.com/daveroverts/bmac/commit/eacdd9ed4fcf3d57bf59cff5a61476c4c9f9bf43)), closes [#596](https://github.com/daveroverts/bmac/issues/596)

# [3.0.0](https://github.com/daveroverts/bmac/compare/v2.8.6...v3.0.0) (2023-04-03)


### Bug Fixes

* **npm:** Drop node v14 support ([1369abf](https://github.com/daveroverts/bmac/commit/1369abf316b552ef9f4787e5b5ea1bab935e8510))


### BREAKING CHANGES

* **npm:** Dropped support for node v14. There where issues with alpinejs

## [2.8.6](https://github.com/daveroverts/bmac/compare/v2.8.5...v2.8.6) (2023-04-03)


### Bug Fixes

* **sail:** up sail php to 8.1 ([c595010](https://github.com/daveroverts/bmac/commit/c595010d56d1d14ed9fcdeadf90f5722e846f8c2))

## [2.8.5](https://github.com/daveroverts/bmac/compare/v2.8.4...v2.8.5) (2022-12-05)


### Bug Fixes

* disable user endpoint ([254302f](https://github.com/daveroverts/bmac/commit/254302f9e92e1029e5365cf51df7549e9d7b0ff2))

## [2.8.4](https://github.com/daveroverts/bmac/compare/v2.8.3...v2.8.4) (2022-12-05)


### Bug Fixes

* **deps:** downgrade sweetalert2 to 11.4.8 ([9671671](https://github.com/daveroverts/bmac/commit/96716710402757870ea4cf256bd6ce6a5627fa1a))

## [2.8.3](https://github.com/daveroverts/bmac/compare/v2.8.2...v2.8.3) (2022-11-14)


### Bug Fixes

* add bors.toml ([3ec082c](https://github.com/daveroverts/bmac/commit/3ec082c69f09d2a4739b7bebcf066cdd21921f21))

## [2.8.2](https://github.com/daveroverts/bmac/compare/v2.8.1...v2.8.2) (2022-11-02)


### Bug Fixes

* **build:** add laravel pint ([79c0650](https://github.com/daveroverts/bmac/commit/79c065025fd81cbab2e83a2c8d58d2eb6b3753a3))
* convert commonjs imports to esm imports ([b85cdee](https://github.com/daveroverts/bmac/commit/b85cdee16bdd7924608c994ef787aa7dd0c68663))

## [2.8.1](https://github.com/daveroverts/bmac/compare/v2.8.0...v2.8.1) (2022-10-31)


### Bug Fixes

* **build:** add build command to match vite commands ([d1d84c9](https://github.com/daveroverts/bmac/commit/d1d84c934c727f3d148d913822d7b3f2d4ed8aa7))


### Reverts

* ci(ci): run tests parallel ([85fb10d](https://github.com/daveroverts/bmac/commit/85fb10d6fde1ace792e0d531aedeccf05d156b6c))

# [2.8.0](https://github.com/daveroverts/bmac/compare/v2.7.2...v2.8.0) (2022-06-02)


### Features

* drop php 8.0 support ([ac77241](https://github.com/daveroverts/bmac/commit/ac772415f81f035508b6403118d9f6c01d7d3b4e))

## [2.7.2](https://github.com/daveroverts/bmac/compare/v2.7.1...v2.7.2) (2022-02-27)


### Bug Fixes

* fix multi-flight route assign template ([dc0a639](https://github.com/daveroverts/bmac/commit/dc0a6398a6738962b7804084554960afc7424d0b))

## [2.7.1](https://github.com/daveroverts/bmac/compare/v2.7.0...v2.7.1) (2022-02-23)


### Bug Fixes

* **AirportsImport:** fix validation errors ([2b82f6f](https://github.com/daveroverts/bmac/commit/2b82f6fd75411b7b33c644abe75473f301274710))

# [2.7.0](https://github.com/daveroverts/bmac/compare/v2.6.5...v2.7.0) (2022-02-22)


### Features

* add sentry as extra logging service ([1e793ab](https://github.com/daveroverts/bmac/commit/1e793ab8e7b464c78d4ab1179fccaccc03b8eb03))

## [2.6.5](https://github.com/daveroverts/bmac/compare/v2.6.4...v2.6.5) (2022-02-13)


### Bug Fixes

* fix first login not logging in ([d0eda66](https://github.com/daveroverts/bmac/commit/d0eda6606e635664a535e01bf47f42724db64561)), closes [#408](https://github.com/daveroverts/bmac/issues/408)
* **Helper.php:** fix for redeclare messages ([85711c8](https://github.com/daveroverts/bmac/commit/85711c810d58f081b363bb0a3c1db5f093aabeb9))

## [2.6.4](https://github.com/daveroverts/bmac/compare/v2.6.3...v2.6.4) (2022-02-12)


### Bug Fixes

* upgrade to laravel 9 ([f582f33](https://github.com/daveroverts/bmac/commit/f582f337eeb903a0827a467f93bf29924c6962e0))

## [2.6.3](https://github.com/daveroverts/bmac/compare/v2.6.2...v2.6.3) (2022-01-12)


### Bug Fixes

* Remove active class from logout ([9e11108](https://github.com/daveroverts/bmac/commit/9e11108fea912af15cc036b73df5ad886e58434d)), closes [#409](https://github.com/daveroverts/bmac/issues/409)
* Remove events divider if there's no event ([7f7f0db](https://github.com/daveroverts/bmac/commit/7f7f0db64fd75193d60d8a56ae771473e820be78)), closes [#410](https://github.com/daveroverts/bmac/issues/410)

## [2.6.2](https://github.com/daveroverts/bmac/compare/v2.6.1...v2.6.2) (2022-01-11)


### Bug Fixes

* re-add event / airport links to booking views ([96c639a](https://github.com/daveroverts/bmac/commit/96c639aefd56f916ef481ee7c4da1ba8704837c9))

## [2.6.1](https://github.com/daveroverts/bmac/compare/v2.6.0...v2.6.1) (2022-01-06)


### Bug Fixes

* SendEventFinalInformationNotification sending email to booked user ([5bf1831](https://github.com/daveroverts/bmac/commit/5bf1831d7471d2ebba76fcc0160896e4be855384)), closes [#405](https://github.com/daveroverts/bmac/issues/405)

# [2.6.0](https://github.com/daveroverts/bmac/compare/v2.5.2...v2.6.0) (2022-01-02)


### Bug Fixes

* **AirportImport:** fix majority of airports not importing ([492cfec](https://github.com/daveroverts/bmac/commit/492cfec0041bfa2f6246e7123270e29594bc871a))


### Features

* add coordinates to airport model ([fb88e9f](https://github.com/daveroverts/bmac/commit/fb88e9f0689190a55f9433e8bf9405e749f44903)), closes [#194](https://github.com/daveroverts/bmac/issues/194)
* **AirportImport:** replace route with command ([6e2f000](https://github.com/daveroverts/bmac/commit/6e2f00015ee9617ce5302a053f2599aa33b6ed85))
* **AirportsImport:** add better validation to airport import ([6b1ae83](https://github.com/daveroverts/bmac/commit/6b1ae83959c82d22eabd7cfd60ed8263e2c7330d))
* **AirportsImport:** change airport import file source ([bb0859f](https://github.com/daveroverts/bmac/commit/bb0859f042e5be75343cea31851b49497f0c5c45))


### Performance Improvements

* **AirportImport:** AirportImport now runs on queue ([f7170fe](https://github.com/daveroverts/bmac/commit/f7170fe33b408a9eb4ab9f65938a576015dbbeee))

## [2.5.2](https://github.com/daveroverts/bmac/compare/v2.5.1...v2.5.2) (2022-01-01)


### Bug Fixes

* fix missing time in flatpickr ([036bf0b](https://github.com/daveroverts/bmac/commit/036bf0b38571cc6e2fd51c06667987dc6950e23a))

## [2.5.1](https://github.com/daveroverts/bmac/compare/v2.5.0...v2.5.1) (2022-01-01)


### Bug Fixes

* fix missing styling for flatpickr ([5a2e01b](https://github.com/daveroverts/bmac/commit/5a2e01b1cb8beb2aadc4b0223ba2231626e4b066))

# [2.5.0](https://github.com/daveroverts/bmac/compare/v2.4.0...v2.5.0) (2022-01-01)


### Features

* Add alpine.js ([ac036e2](https://github.com/daveroverts/bmac/commit/ac036e2fc64fd067f62bcc363fa0e0946e66919f))
* add blade-ui-kit package ([d52915c](https://github.com/daveroverts/bmac/commit/d52915ca1dff9744dc1f659c2039632b890ad366))
* **admin:** replace jquery-ui datepicker with flatpickr ([9d91ff1](https://github.com/daveroverts/bmac/commit/9d91ff1fe49e465dc2e3775a83d8c9a3ee94bb25)), closes [#122](https://github.com/daveroverts/bmac/issues/122)
* move tinymce to separate js file ([ac732d8](https://github.com/daveroverts/bmac/commit/ac732d8ddd38af46ec75241d4abc58321916ee72))

# [2.4.0](https://github.com/daveroverts/bmac/compare/v2.3.0...v2.4.0) (2021-12-30)


### Bug Fixes

* airports.import route could not be called by name ([90b265b](https://github.com/daveroverts/bmac/commit/90b265b653ffaa06c44af253d5c076895ff7d184))


### Features

* Add ability to delete unused airports ([46b3d2f](https://github.com/daveroverts/bmac/commit/46b3d2f31f93463ad2321eb689aeda4a9dfde562)), closes [#399](https://github.com/daveroverts/bmac/issues/399)

# [2.3.0](https://github.com/daveroverts/bmac/compare/v2.2.7...v2.3.0) (2021-12-28)


### Features

* Add commitizen with cz-commitlint adapter ([476f56a](https://github.com/daveroverts/bmac/commit/476f56ad4e24285adaf1c9531d7e8a64eecbb216))
* Add semantic-release ([856d3b0](https://github.com/daveroverts/bmac/commit/856d3b05e2e6f64dcf20e80c848933fb34f8ba68))

## [v2.2.7](https://github.com/daveroverts/bmac/compare/v2.2.6...v2.2.7) - 2021-12-25

### Added
- Added PHP 8.1 support
- All e-mails now include the event name as part of subject.

## [v2.2.6](https://github.com/daveroverts/bmac/compare/v2.2.5...v2.2.6) - 2021-12-13

### Added
- Added [protonemedia/laravel-form-components](https://github.com/protonemedia/laravel-form-components) for all forms. Bootstrap 4 stuff have been published and changed to support custom forms (for Bootswatch Flatly) as much as possible. The only one I didn't change was input file.
- All strings (the ones I looked at) while adding laravel-form-components are now translatable.
- Added `EventCleanupReservations` job + command
- Added ability to delete bookings, in case you screwed up import, and want to do that again.
- Added following to `EventResource`
  - `url`: URL of the event for easier access
  - `total_bookings_count`: Total bookings that are in the system for the event.
  - `available_bookings_count`: Bookings that are still available to be booked.

### Changed
- Changed some flash messages.
- Lots of old migrations that I screwed up back when I started this project in 2018

### Removed
- Removed (renatomarinho/laravel-page-speed)[https://github.com/renatomarinho/laravel-page-speed] as it gave to too many headaches, and I always just disabled it because of that.
- Removed `BookingController removeOverdueReservations()`, replaced by `EventCleanupReservationsJob`
- Dropped support for PHP 7.4
- Removed route `/bookings` | `bookings.index`.

## [v2.2.5](https://github.com/daveroverts/bmac/compare/v2.2.4a...v2.2.5) - 2021-11-14

### Changed
- `master` branch renamed to `main`
- Laravel Horizon and Laravel Telescope use dark theme by default.
- Fix for Laravel Horizon and Laravel Telescope gates failing in non-local environments
- Fix for Bootstrap pagination + jQuery UI (for datepicker) missing CSS.
- The very first `users` table migration now does not include unique index. #357

## [v2.2.4a](https://github.com/daveroverts/bmac/compare/v2.2.4...v2.2.4a) - 2021-11-08

### Changed
- Updated config files in `config` to match default Laravel 8 as much as possible.
- Updated `.env.example` to match default Laravel 8 as much as possible.

## [v2.2.4](https://github.com/daveroverts/bmac/compare/v2.2.3...v2.2.4) - 2021-11-07

### Added

- Added [laravel-mix-purgecss](https://github.com/spatie/laravel-mix-purgecss) to minify css.
- Added [Laravel Horizon](https://laravel.com/docs/master/horizon).

## [v2.2.3](https://github.com/daveroverts/bmac/compare/v2.2.2b...v2.2.3) - 2021-11-06

### Added

- Added [AWS SDK for PHP](https://github.com/aws/aws-sdk-php) to support services like S3, SES and SQS

## [v2.2.2b](https://github.com/daveroverts/bmac/compare/v2.2.2a...v2.2.2b) - 2021-10-24

### Added

- Added [Laravel Sail](https://laravel.com/docs/master/sail) with `.devcontainer`

### Changed

- Fix for send test email not working (again)

## [v2.2.2a](https://github.com/daveroverts/bmac/compare/v2.2.2...v2.2.2a) - 2021-10-24

### Changed

- README.md rewritten
- Fix for send test email not working

## [v2.2.2](https://github.com/daveroverts/bmac/compare/v2.2.1...v2.2.2) - 2021-10-09

### Changed

- Deployment package changed from ``lorisleiva/laravel-deployer`` to ``deployphp/deployer``
  - This is temporary for PHP 8 support, I'll move the deployment script somewhere else later on.
- PHP 8 support
- `import_template.xlsx` now uses correct header values.

## [v2.2.1](https://github.com/daveroverts/bmac/compare/v2.2.0...v2.2.1) - 2021-04-03

### Changed

- `BookingResource` times return `null` instead of '-' if not set.

## [v2.2.0](https://github.com/daveroverts/bmac/compare/v2.1.0.e...v2.2.0) - 2021-01-29

### Added

- Added `EventLink`, a copy of `AirportLink`

### Removed

- Removed old static oceanic briefing, use the new `EventLink` for that.

## [v2.1.0.e](https://github.com/daveroverts/bmac/compare/v2.1.0.d...v2.1.0.e) - 2021-01-05

### Changed

- Fix for times not showing in 'views.booking.edit' view.

## [v2.1.0.d](https://github.com/daveroverts/bmac/compare/v2.1.0.c...v2.1.0.d) - 2021-01-05

### Added

- Added '/ddev' to .gitignore.
- Validation for aircraft_type in import.

### Changed

- Fix for is_editable always being ignored in import.
- Fix for destination not showing in 'views.booking.edit' view.

## [v2.1.0.c](https://github.com/daveroverts/bmac/compare/v2.1.0.b...v2.1.0.c) - 2021-01-03

### Added

- Re-Added 'route' as extra optional import field.

## [v2.1.0.b](https://github.com/daveroverts/bmac/compare/v2.1.0.a...v2.1.0.b) - 2021-01-03

### Added

- Added 'oceanicTrack' as extra optional import field.
- Added 'fl' as extra optional import field.

### Changed

- Fixed issue where empty notes in import return HTTP 500.
- PHP 8 support.

## [v2.1.0.a](https://github.com/daveroverts/bmac/compare/v2.1.0...v2.1.0.a) - 2020-12-22

### Changed

- Fixed issue where empty callsigns in import return HTTP 500.
- Renamed 'EOBT' to 'CTOT' in example label.

## [v2.1.0](https://github.com/daveroverts/bmac/compare/v2.0.0...v2.1.0) - 2020-12-14

### Added

- Added Events and Listeners for the Notifications we already have.
- Added option to use different OAuth2 Provider if you don't want to use Vatsim-Connect #90, thanks to @blt950
- `notes` now work for all event types

### Changed

- Deployment is now done using Github Actions instead of Gitlab CI.
- ``FinalInformationEmail`` is now generic.
- `flights.route` changed from `varchar` to `text` to allow longer routes.
- Upgrade to Laravel 8
- Flash messages no longer show that a e-mail was sent.
- Booking airports are now optional, and won't show in views / emails if one hasn't been set.
- Replaced ``rap2hpoutre/fast-excel`` with ``maatwebsite/excel``
- ``booking.overview`` now uses polling depending if it's needed
- User e-mail no longer unique

### Removed

## [v2.0.0](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v2.0.0...v1.5.3) - 2020-06-14

### Added

- Vatsim SSO replaced with Vatsim Connect
- `BookingAdminController@import()` now supports Route
- [davejamesmiller/laravel-breadcrumbs](https://github.com/davejamesmiller/laravel-breadcrumbs) replaced with [tabuna/breadcrumbs](https://github.com/tabuna/breadcrumbs)
- Possiblity to change the default Bootswatch Flatly colors #23 + various site variables #16, thanks to @blt950
- Laravel Livewire, replaces current ``bookings.overview``

### Changed

- Removed unique index for `icao` in `2018_06_06_172719_create_airports_table.php` to fix a problem in the first migrations, Thanks to @blt950
- Upgraded to Laravel 7
- `BookingAdminController@import()` now supports even more empty fields
- Homepage / Upcoming Events page layout #23, thanks to @blt950

### Removed

- Laravel Passport, as it was not really used

## [v1.5.3](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.3...v1.5.2) - 2020-03-04

### Changed

- BookingController@export() for normal events now includes ETA, and now never falls back to event times

## [v1.5.2](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.2...v1.5.1.e) - 2020-02-16

### Added

- `final_information_email_sent_at` to `Booking` model to keep track if the 'final_information_email' was already sent.
- It's now possible to not notify users when a booking is changed, should that be needed.
- We can redirect to the `events.show` page if one was opened before logging in.

### Changed

- Always empty `SELCAL` from `Booking` when cancelling one. We never need that for unbooked flights
- Fixed issue where mutators would not set something to null when actually needed.
- Removed some mutators and accessors from `Booking` model that got moved to the `Flight` model
- Fixed issue where `BookingAdminController@update()` did not take the `Flight` model changes
- Don't show `Send e-mail` button if there's no user coupled to a booking
- The order thingy for multi city
- `login` route no longer accepts a optional Booking, it now accepts either `booking` or `event` in the GET request.

## [v1.5.1.e](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.1.e...v1.5.1.d) - 2020-01-24

### Added

- Route is now included in booking.confirmed email if one is actually set

### Changed

- Fix for `BookingAdminController@autoAssign()` giving 500's. Will have to optimise the check later on.

## [v1.5.1.d](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.1.d...v1.5.1.c) - 2020-01-22

### Added

- Bookingsexport now contains aircraft

### Changed

- `BookingController@edit()` 'Already reserved' message to be more understanding

## [v1.5.1.c](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.1.c...v1.5.1.b) - 2020-01-17

### Changed

- Email stuff

## [v1.5.1.b](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.1.b...v1.5.1.a) - 2020-01-17

### Changed

- Some more email stuff and added notes to view

## [v1.5.1.a](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.1.a...v1.5.1) - 2020-01-17

### Changed

- Email styling

## [v1.5.1](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.1...v1.5.0.c) - 2020-01-15

### Added

- Export for Multi-city event type (with e-mails and with CTOT's)
- Added `auth.isLoggedIn` middleware to `BookingController@edit()` that you are logged in
- E-mail template for Multi city event type
- Route assign for multi-city event type

### Changed

- In the navbar, the Dutch VACC logo's are now routing to the Dutch VACC website
- Route for `bookings.autoAssignForm` + ``bookings.autoAssign` is now URL friendly

## [v1.5.0c](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.0.c...v1.5.0.b) - 2020-01-07

### Changed

- Fix for `pic` undefined in some views

### Changed

- `event.admin.import` view formats now include `<abbr>`'s to better explain what's needed

## [v1.5.0b](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.0.b...v1.5.0.a) - 2020-01-04

### Changed

- `HomeController@index()` `$events` temporary puts `Multi-City` events below the rest. This is temporary, and will be replaced with a `order_by` soon

## [v1.5.0a](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.0.a...v1.5.0) - 2019-12-30

### Changed

- in `booking.overview` views, the 'bookings will be available at x' is now a h3 with a br

## [v1.5.0](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.5.0...v1.4.2) - 2019-12-29

### Added

- Event type 'multi city'
- `Flight` model, which takes over most fields from `Booking` model
- Some separate views for multi city event type (too lazy to combine for now)

## [v1.4.2](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.4.2...v1.4.1) - 2019-10-11

### Added

- Added `AdminController`, that is used by all AdminControllers. It uses the `IsAdmin` Middleware by default.
- Added `nextEventsForFaq()` helper function, that makes use of the new parameter found in `nextEvents()` (see below).
- [Laravel Passport](https://laravel.com/docs/5.8), at the time of writing, only to prepare to consume own API.
- AutoAssign now has the possibility to auto-assign all flights, regardless of being booked, if needed.
- Added `facade/ignition`

### Changed

- Controllers have been split into normal and AdminControllers
- Views have been split into normal and admin views.
- Requests have been split into normal and admin requests.
- `routes/web.php` now only includes calls to controllers.
- Pretty much all routes have been renamed (admin routes now has `admin.` as prefix)
- Fixed issue where it was never possible to update a FAQ item.
- `nextEvents()` now accepts parameter to use `with()` to prevent N+1 problem
- Upgraded to Laravel 6.0
- Fixed issue where a user could book a flight, after 10 minutes has passed, and crash the whole `booking.overview` view

### Removed

- Removed Default Auth scaffolding, as it was never used (except some parts of `LoginController`.
- Removed `pragmarx/version`, as it was never used

## [v1.4.2](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.4.2...v1.4.1) - 2019-10-11

### Added

- Added `AdminController`, that is used by all AdminControllers. It uses the `IsAdmin` Middleware by default.
- Added `nextEventsForFaq()` helper function, that makes use of the new parameter found in `nextEvents()` (see below).
- [Laravel Passport](https://laravel.com/docs/5.8), at the time of writing, only to prepare to consume own API.
- AutoAssign now has the possibility to auto-assign all flights, regardless of being booked, if needed.
- Added `facade/ignition`

### Changed

- Controllers have been split into normal and AdminControllers
- Views have been split into normal and admin views.
- Requests have been split into normal and admin requests.
- `routes/web.php` now only includes calls to controllers.
- Pretty much all routes have been renamed (admin routes now has `admin.` as prefix)
- Fixed issue where it was never possible to update a FAQ item.
- `nextEvents()` now accepts parameter to use `with()` to prevent N+1 problem
- Upgraded to Laravel 6.0
- Fixed issue where a user could book a flight, after 10 minutes has passed, and crash the whole `booking.overview` view

### Removed

- Removed Default Auth scaffolding, as it was never used (except some parts of `LoginController`.
- Removed `pragmarx/version`, as it was never used

## [v1.4.1](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.4.1...v1.4.0c) - 2019-08-13

### Changed

- Navbar now has a extra link to goto it's bookings
- Homepage now shows all online events that have 'show on homepage' enabled
- 'Open Booking Table' button is now moved to the bottom and middle

## [v1.4.0c](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.4.0c...v1.4.0b) - 2019-08-13

### Changed

- `EventPolicy@view` now always returns true

## [v1.4.0b](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.4.0b...v1.4.0a) - 2019-08-13

### Changed

- `EventController@show` no longer uses `EventPolicy@view`

## [v1.4.0a](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.4.0a...v1.4.0) - 2019-08-13

### Changed

- `events.show` now no longer uses the `IsAdmin` middleware

## [v1.4.0](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.4.0...v1.3.0) - 2019-08-12

### Added

- You can now use `DB_LOWER_STRING_LENGTH=true` in the `.env` file to use shorter string lengths (especially for indexes)
- `events.admin.show`, which is a copy of `events.show`
- In `home` and `events.show`, the word 'the' has been added before the event name + date
- A `Event` can now be shown on the homepage or not

### Changed

- CI images now use 7.3 alpine images <https://github.com/edbizarro/gitlab-ci-pipeline-php>
- `booking.overview` now only shows Vatsim ID instead of name + Vatsim ID
- `events.show` is now something that's reachable for normal users
- Fixed issue where it was no longer possible to link events and FAQ items
- `nextEvents()` now has a 3th parameter to show events that needs to be shown on the homepage
- `nextEvent()` now has a optional parameter to only show the first event that needs to be shown on the homepage.
- The navbar got a major overhaul
  - `bookings.index` (Bookings) button has been removed
  - Added a dropdown that shows online events, with a route to `events.show` for each of them
  - Within each event, if a user has booking(s) for a event, they are also shown. This replaces the separate 'My booking' / callsigns items.
  - For the admin items, the detection of active routes is improved to include more then just index

## [v1.3.0](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.3.0...v1.2.0a) - 2019-07-27

### Added

- SonarQube Scans, thanks to @Johnnei
- Bugsnag Browser integration
- Login + Logout are now logged
- FAQ is now a CRUD thingy
- E-mail tester for event E-mails
- A event can now be marked as online/offline
- `nextEvents()` now also accepts a second parameter `showAll`, default false. This can be used to show offline events
- A `Booking` now has `is_editable` to determine if a user can edit some details (`callsign` and `acType`)

### Changed

- `oceanicFL` is now always nullable
- `Airport`, `AirportLink`, and `Event` now use 1 form, instead of 2 different for `create` and `edit`
- `BookingController@store()` Bulk save now allows a float as separator (examples: 1.5 and 1.25)
- Changed `table-primary` to `table-active`
- [Laravel Telescope](https://laravel.com/docs/5.7/telescope) is now also enabled outside of local. Admin rights are needed to access.
- `Airport` `getFullNameAttribute()` now uses name by default in case you are not logged in (same behaviour as when you create account for the first time).
- Updated to Laravel 5.8
- A `Event` is now only reachable via the slug to prevent PostgreSQL issues
- `booking.show` will only show a edit button if a booking is editable
- When editing a booking you already own, you won't see the 'Slot reserved' message
- `booking.create` and `booking.admin.edit` now only fills in `CTOT` and `ETA` with it's value, and won't return the current time

### Security

- [CVE-2019-10905](https://github.com/erusev/parsedown/issues/699)

## [v1.2.0a](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.2.0a...v1.2.0) - 2019-04-17

### Changed

- Fix for Booking import not working, due to `airports` table change (id [int])

## [v1.2.0](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.2.0...v1.1.0) - 2019-02-11

### Added

- [Laravel Telescope](https://laravel.com/docs/5.7/telescope) as dev dependency, only used local
- Bugsnag recipe for Deployer
- Gates/Policies
- `mix-manifest.json` once again excluded (not sure what past me was thinking)

## [v1.1.0](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v1.1.0...v1.0.0) - 2018-12-27

### Added

- [spatie/laravel-activitylog](https://github.com/spatie/laravel-activitylog)
  - `.env`: `ACTIVITY_LOGGER_ENABLED`, default `true`
- Factories:
  - `AirportFactory`
  - `AirportLinkFactory`
  - `BookingFactory`
  - `EventFactory`
- Tests:
  - `AirportLinkTest`
  - `BookingsTest`
- `fullName` attribute for `Airport` model
- A warning if you try to do something with `yarn`
- `laravel-query-detector` as dev dependency
- Eager loading to several controllers / view to make them load faster, thanks to `laravel-query-detector`:
  - `BookingController@index()` / `booking.overview`
  - `AirportController@index()` / `airport.overview`
  - `AirportLinkController@index()` / `airportLink.overview`
  - `EventController@index()` / `event.overview`
- Check in `BookingController@destroy()` and `BookingController@adminEdit` to prevent data being edited after a event has ended
- [sweetalert2](https://github.com/sweetalert2/sweetalert2)
- `scripts` stack, placed below the default scripts
  - This is used to show SweetAlert, but can be used for others things if needed.
- Confirm messages to most 'destructive' actions (deletes and emails).
- Duplicate check for `ICAO` and `IATA` in `StoreAirport` request
- `id` (auto-increment) to Airport Model.
- API Resource:
  - `/events/upcoming/{limit?}`, which is the same as `/events`, but with a optional limit (default 3)
  - `/api/events` now has pagination
  - `/events/{event}/bookings`, which shows all **booked** bookings related to the event
  - `BookingResource` + `EventResource`:
    - Links have been added to both `dep` and `arr`, routing to `AirportResource`
  - `BookingResource`:
    - Link to the user has been added.
    - `full_name` and `event_name` have been added
- Route binding for `event` now accepts `id` and `slug`
- `holdOnWeGotABadAss()` that replaces all RickRolls

### Changed

- `AirportTest` and `EventTest`
- `.env.testing` + `MYSQL_DATABASE`
  - `DB_DATABASE` added `_test` in the name
- Optimizes `$fillable` vs `$guarded` in Models.
- Some models use `Request->all()` now
- `yarn` to `npm` in GitLab CI.
- `npm install` changed to `npm ci`
- `Laravel Mix` has been updated from v2 to v4
- The old alerts have been replaced by SweetAlert
- `events.email.final` is now a `PATCH` route
- `bookings.cancel` is now a `PATCH` route
- `id` is now the primary key for the Airport Model.
- Lots of views, emails, requests, and controllers have been changed to work with the new changes.
- API Resource:
  - Resources that showed `AirportResource`, now only show the ICAO
  - `BookingResource`:
    - `user` now only shows the id or `null`
    - `event` (name) replaced with `event_id`
- All `Mailables` have been converted to `Notifications`. For now, E-mails, but it could be expanded to notifications on the site
- CI script

### Removed

- `yarn.lock` (replaced by `package-lock.json`)
- API Resource:
  - `meta` removed from all collections
  - `AirportLinkResource`:
    - `airport` removed. Was a bit strange to include that, as you should only get `AirportLink` via `Airport`

## [v1.0.0](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.7.0c...v1.0.0) - 2018-12-15

### Added

- Redirect to a booking if logging in (and available)
- `nextEvent()`, which is now placed in `routes/web.php` for route `/` + `BookingController@index()`
- [laravel-breadcrumbs](https://github.com/davejamesmiller/laravel-breadcrumbs)
- Extra `/` in `public/robots.txt`
- The following API resources / routes:
  - AirportLinkResource
  - AirportLinksCollection
  - AirportResource / `/airports/{airport}`
  - AirportsCollection / `/airports`
  - BookingResource / `/bookings/{booking}`
  - BookingsCollection / `/bookings`
  - EventResource / `/events/{event}`
  - EventsCollection / `/events`
  - UserResource / `/users/{user}`
  - UsersCollection / `/users`
- PHP CodeSniffer xml file, source: [https://medium.com/@nandosalles/the-ruleset-phpcs-for-my-laravel-projects-a54cb3c95b31](https://medium.com/@nandosalles/the-ruleset-phpcs-for-my-laravel-projects-a54cb3c95b31)
- `EventController@destroy()`
- Relation `Airport`->`Event` `eventDep` + `eventArr`
- `EventController@update()`
- `UpdateEvent` Request
- `events.show` now actually does something
- `BookingController@store()` now allows same CTOT's, as long as the Departure Airports are different.
- Enum `AirportView`:
  - 0 = `NAME`: Amsterdam Airport Schiphol - EHAM | [AMS]
  - 1 = `ICAO`: EHAM - Amsterdam Airport Schiphol | [AMS]
  - 2 = `IATA`: AMS - Amsterdam Airport Schiphol | [EHAM]
  - This is now added in the `users` Model. Users can now choose what to see by default in views (except e-mails, that might come in later).
- `use_monospace_font` Allows users to see `callsign` and `aircraft` with a monospace font.
- `users` prefix:
  - `settings`:
    - Makes it possible to edit user settings (see previous 2 points)

### Changed

- Upcoming event order is now correct
- `BookingController@edit()` had one `flashMessage()` that did not show correctly
- Airports now use a `orderBy('ICAO')`
- Relation `Event`->`dep` renamed to `Event`->`airportDep`
- Relation `Event`->`arr` renamed to `Event`->`airportArr`
- Both of these relations where not in use before, but if called, it would not really work due to same names.
- When creating an event, `dep` and `arr` are now separated, and now actually save in the database
- `event.create` now picks up old values correctly
- Some if statements in `BookingController` and `booking.overview` now check if the dateTime are on the current minute (example: Bookings should be available at 0000z, not a minute later)

## [v0.7.0c](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.7.0b...v0.7.0c) - 2018-12-14

### Changed

- Final information E-mail for the Holland - America line event [KBOS-EHAM]

## [v0.7.0b](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.7.0a...v0.7.0b) - 2018-11-25

### Changed

- SELCAL validation was wrong at one point. This is now solved

## [v0.7.0a](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.7.0...v0.7.0a) - 2018-11-25

### Changed

- Oceanic PDF is no longer available. Changed to VNAS information instead

## [v0.7.0](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.8b...v0.7.0) - 2018-11-25

### Added

- [renatomarinho/laravel-page-speed](https://github.com/renatomarinho/laravel-page-speed)
  - This was **not** the cause of JS/CSS not initialising
- `mix.extract()`
- `booking.export` in `laravel-page-speed` `skip`
- `bookings.event.index` This will now be used to show the Slot Table (`booking.overview`)
- A 301 redirect from `/booking` to `/bookings` (`bookings.index`). Plan is to keep this for at least 2 events

### Changed

- Most URL's now include a extra 's'
- Production stage will now use both dependencies again. This was the reason the JS/CSS files where not included in production, but where included in dev
- `app.css` and `app.js` in `app.blade.php` now use `mix()` instead of `asset()` for better detection for versioning
- `FAQ` nows shows up again in the navbar. Text is also changed for the `Holland - America Line [KBOS-EHAM]`
- If event is a `ONEWAY` event, filter buttons are hidden

## [v0.6.8b](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.8a...v0.6.8b) - 2018-11-23

### Changed

- `users`.`division` is now nullable. In case a member did not join a division yet.

## [v0.6.8a](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.8...v0.6.8a) - 2018-11-19

### Removed

- [renatomarinho/laravel-page-speed](https://github.com/renatomarinho/laravel-page-speed)

## [v0.6.8](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.7c...v0.6.8) - 2018-11-19

### Added

- [renatomarinho/laravel-page-speed](https://github.com/renatomarinho/laravel-page-speed)

### Changed

- Request `StoreBooking()` callsign and aircraft rules are slightly changed
- Moves [fzaninotto/Faker](https://github.com/fzaninotto/Faker) to a normal dependency
- Fixes issue where tinyMCE did not initialise in event.sendEmail

## [v0.6.7c](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.7b...v0.6.7c) - 2018-11-13

### Changed

- CTOT and ETA changes in update process

## [v0.6.7b](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.7a...v0.6.7b) - 2018-11-13

### Added

- ETA to:
  - `booking.admin.edit` view
  - `AdminUpdateBooking` validator
  - `BookingController@adminUpdate()`
  - `booking.changed` email

## [v0.6.7a](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.7...v0.6.7a) - 2018-11-02

### Changed

- Some actions in `event.overview` and `booking.edit` have different or new checks.

## [v0.6.7](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.6...v0.6.7) - 2018-11-02

### Changed

- Laravel Mix versioning will now only run with `yarn run prod`
- `mix-manifest.json` will be included again

### Removed

- [Laravel Dusk](https://laravel.com/docs/5.7/dusk)

## [v0.6.6](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.5...v0.6.6) - 2018-11-02

### Added

- Meta tag to disallow robots for the whole website
- TinyMCE (again, but now via Laravel Mix). Seems that it was removed in v0.6.0 by accident after assuming it was already done via Mix.

### Changed

- Image on homepage now uses `img-fluid` and `rounded`
- `BookingController@index()` now also orders by callsign if CTOT/ETA is the same
- `BookingController@cancel()` can once again make some variables `null` if event allows it

### Removed

- `public\mix-manifest.json`, CI generates this already

## [v0.6.5](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.4...v0.6.5) - 2018-10-11

### Added

- `AirportController`:
  - `edit()`
  - `update()`
  - `destroy()`
- `AirportLinkController`
  - `index()`
  - `edit()`
  - `update()`
  - `destroy()`
- [lorisleiva/laravel-deployer](https://github.com/lorisleiva/laravel-deployer)

### Changed

- Deployment procedure, due to [lorisleiva/laravel-deployer](https://github.com/lorisleiva/laravel-deployer) being added

### Removed

- `AirportLinkController@show()`
- [svenluijten/artisan-view](https://github.com/svenluijten/artisan-view) as dev dependency
- `JS` and `CSS` files from the repository. They will now be generated, and uploaded on each deployment

## [v0.6.4](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.3...v0.6.4) - 2018-10-09

### Added

- Pagination for `events.overview`
- `Groupflight` in `EventType` Enum and `event_types` table
- The following event variables in `events` table
  - `import_only`
  - `uses_times`
  - `multiple_bookings_allowed`
  - `is_oceanic_event`
- Event details on homepage if active
- `image_url` in `events` table

### Changed

- Homepage now checks if event is active, and fill the title, date, and description

## [v0.6.3](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.2...v0.6.3) - 2018-09-29

### Changed

- Saving AirportLink works again
- `BookingController@index()` will now use `strtolower()` to make sure the filter always works.
- Fixed `count()` error when saving a single slot.

### Removed

- [webpatser/laravel-uuid](https://github.com/webpatser/laravel-uuid)

## [v0.6.2](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.1...v0.6.2) - 2018-09-28

### Added

- [beyondcode/laravel-er-diagram-generator](https://github.com/beyondcode/laravel-er-diagram-generator) as a dev dependency.
- This changelog.
- `Cancel Reservation` in `booking.edit` view
- `StoreEventRequest`, used by `EventController@store()`

### Changed

- Issue if multiple events where active, ordering was not correct in this case.
- Makes `store()` for the following controllers:
  - AirportController
  - AirportLinkController
  - EventController

## [v0.6.1](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.6.0b...v0.6.1) - 2018-09-25

### Added

- Check if user has multiple bookings in navbar
  - 1 booking: Still same behaviour
  - Multiple: Each callsign will now be shown
- Check in navbar if event is active (between `startBooking` and `endEvent`). If active, and user has booking, they will show (see above).

### Changed

- Fixed issue where title on booking.show, and booking.edit always shows 'My **reservation**'.
- Fixed some spelling here and there.
- Temporary hiding FAQ till I wrote something where admins can do stuff with it.
- Temporary allows users to have multiple bookings (but not reservations)
- Replaces [Laravel Excel](https://github.com/Maatwebsite/Laravel-Excel) for [rap2hpoutre/fast-excel](https://github.com/rap2hpoutre/fast-excel).
  - [rap2hpoutre/fast-excel](https://github.com/rap2hpoutre/fast-excel) was already used in `v0.6.0`, but only for imports.
  - [rap2hpoutre/fast-excel](https://github.com/rap2hpoutre/fast-excel) is now also used for exports, and thus everything related to Laravel Excel has been removed.

### Removed

- `sendFeedbackFrom` from views, controllers, and DB. It was never really used.
  - Alternative (that was already known) would be to send everybody an E-mail with the button shown in `event.overview`

## [v0.6.0](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.5.0...v0.6.0b) - 2018-09-23

### Added

- Gitlab CI:
  - Added 3 stages, `build`, `test`, and `deploy`
  - `build`: Adds `composer` for PHP, and `yarn` for JS/CSS
  - Added `phpcs` in test stage
  - Added deployment to my stage enviroment.
- Support for different event types.
- Import script for airports.
- Import script for bookings.
- `ETA` to a booking.
- Optional filter for departures/arrivals in booking.overview page.

### Changed

- Almost all views, and E-mails have been edited to support the Rotterdam World Port event.
  - At some point, admins can decide what to show in different views / E-mails.
- Homepage for the Rotterdam World Port event

## [v0.5.0](https://gitlab.com/daveroverts/Book-me-a-cookie/compare/v0.4.0...v0.5.0) - 2018-09-16

### Added

- SELCAL validation (not only duplicate check)
- `bookings` table:
  - Adds UUID's, this will be visible by users in the URL's
  - Replaces `reservedBy_id` and `bookedBy_id` with `user_id` and `status`
- Start of using GitLab CI
  - At the moment, only to run PHPUnit, later also to run Laravel Mix.

### Changed

- Some optimalisation on Eloquent models
- Updates FontAwesome to 5.2.0

### Removed

- `package-lock.json` as this project is used with yarn

_Sidenote: I didn't really keep track of changes before v0.5.0_
