<?php require __DIR__ . '/../SOURCE CODE/FRONT END/home_data.php'; ?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Challan — Traffic Services Portal</title>

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <link rel="stylesheet" href="css/home.css?v=<?= filemtime(__DIR__ . '/css/home.css') ?>">
</head>
<body class="min-h-screen flex flex-col bg-light-surface text-light-on-surface font-body antialiased">

  <!-- Shared App Header -->
  <header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="max-w-[1120px] mx-auto px-gutter-md md:px-gutter-lg h-16 flex items-center justify-between gap-gutter-md">
      <a href="index.php" class="inline-flex items-center gap-3 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary rounded">
        <span class="w-9 h-9 rounded bg-light-primary text-light-on-primary inline-flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">traffic</span>
        </span>
        <div class="flex flex-col">
          <span class="font-headline text-title-md text-light-on-surface leading-tight" data-design-text-token="title-md">E-Challan</span>
          <span class="font-body text-body-sm text-light-on-surface-variant hidden sm:inline" data-design-text-token="body-sm">Traffic Services Portal</span>
        </div>
      </a>

      <!-- Desktop Navigation -->
      <nav aria-label="Primary navigation" class="hidden md:flex items-center gap-gutter-lg">
        <a href="index.php" aria-current="page" class="font-label text-label-lg text-light-primary py-1 border-b-2 border-light-primary" data-design-text-token="label-lg">Home</a>
        <a href="driver_login.php" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface py-1 transition-colors duration-state-change" data-design-text-token="label-lg">Pay challan</a>
        <a href="police_login.php" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface py-1 transition-colors duration-state-change" data-design-text-token="label-lg">Issue challan</a>
      </nav>

      <!-- Mobile Menu Toggle -->
      <button id="mobile-menu-btn" type="button" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-nav" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded text-light-on-surface-variant hover:bg-light-surface-container hover:text-light-on-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
      </button>
    </div>

    <!-- Mobile Navigation Drawer -->
    <nav id="mobile-nav" aria-label="Mobile navigation" hidden class="md:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-gutter-md py-gutter-md flex flex-col gap-gutter-sm">
      <a href="index.php" aria-current="page" class="px-3 py-2 rounded bg-light-surface-container-low font-label text-label-lg text-light-primary" data-design-text-token="label-lg">Home</a>
      <a href="driver_login.php" class="px-3 py-2 rounded font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface" data-design-text-token="label-lg">Pay challan</a>
      <a href="police_login.php" class="px-3 py-2 rounded font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface" data-design-text-token="label-lg">Issue challan</a>
    </nav>
  </header>

  <!-- Main Content -->
  <main id="top" class="flex-1 w-full max-w-[1120px] mx-auto px-gutter-md md:px-gutter-lg py-gutter-lg md:py-section flex flex-col gap-section">

    <!-- Hero & Quick Lookup -->
    <section aria-labelledby="hero-title" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
      <div class="lg:col-span-7 flex flex-col items-start gap-gutter-lg">
        <span role="status" class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
          <span class="w-2 h-2 rounded-full bg-light-secondary" aria-hidden="true"></span>
          <span data-design-text-token="label-sm">Simple · Secure · Official</span>
        </span>

        <div class="flex flex-col gap-gutter-md">
          <h1 id="hero-title" class="font-headline text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance" data-design-text-token="display-lg">
            Traffic services, made easier.
          </h1>
          <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty" data-design-text-token="body-lg">
            Manage traffic challans in one place. Drivers can verify and settle outstanding fines online, while traffic officers can issue violation notices in seconds.
          </p>
        </div>


      </div>

      <!-- Quick Challan Status Check Card -->
      <div class="lg:col-span-5">
        <article class="w-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
          <header class="flex items-start justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
              <h2 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Quick challan check</h2>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Check a current challan by its number.</p>
            </div>
            <span class="w-9 h-9 rounded bg-light-surface-container-low text-light-primary inline-flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
            </span>
          </header>

          <form id="quick-lookup-form" method="post" action="index.php#quick-lookup-form" class="flex flex-col gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs w-full">
              <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Challan number</span>
              <div class="flex items-center gap-gutter-sm">
                <input id="challan-input" type="text" inputmode="numeric" name="challan" required maxlength="10" pattern="[0-9]+" placeholder="Challan number" value="<?= htmlspecialchars($number, ENT_QUOTES, 'UTF-8') ?>" aria-describedby="challan-hint" class="flex-1 min-w-0 px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface placeholder:text-light-on-surface-variant/60 font-mono text-mono-md tabular-nums focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change">
                <button type="submit" class="inline-flex items-center justify-center px-gutter-md py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change shrink-0">
                  <span data-design-text-token="label-lg">Check</span>
                </button>
              </div>
              <span id="challan-hint" class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Enter the number printed on your challan.</span>
            </label>
          </form>

          <?php if ($lookup): ?>
          <div id="lookup-result" class="rounded bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-sm">
              <span class="font-mono text-mono-md text-light-on-surface tabular-nums" data-design-text-token="mono-md">Challan #<?= (int)$lookup['NO'] ?></span>
              <span role="status" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                <span data-design-text-token="label-sm">On record</span>
              </span>
            </div>
            <div class="grid grid-cols-2 gap-gutter-sm pt-gutter-xs border-t border-light-outline-variant">
              <div class="flex flex-col">
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Rule broken</span>
                <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md"><?= htmlspecialchars($lookup['violations'] ?? 'Not listed', ENT_QUOTES, 'UTF-8') ?></span>
              </div>
              <div class="flex flex-col text-right">
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Total amount</span>
                <span class="font-label text-label-lg text-light-on-surface tabular-nums" data-design-text-token="label-lg"><?= $lookup['TOTAL_AMT'] === null ? 'Not listed' : '&#8377;' . number_format($lookup['TOTAL_AMT']) ?></span>
              </div>
              <div class="flex flex-col">
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Vehicle RC no.</span>
                <span class="font-mono text-mono-md text-light-on-surface tabular-nums" data-design-text-token="mono-md"><?= $lookup['rc_end'] === null ? 'Not listed' : '****' . htmlspecialchars($lookup['rc_end']) ?></span>
              </div>
              <div class="flex flex-col text-right">
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Date</span>
                <span class="font-body text-body-sm text-light-on-surface tabular-nums" data-design-text-token="body-sm"><?= htmlspecialchars($lookup['DATE'] ?? 'Not listed') ?></span>
              </div>
            </div>
          </div>

          <?php elseif ($lookupError): ?><div id="lookup-error" role="alert" class="rounded bg-light-error-container/60 border border-light-error/30 p-gutter-md flex items-start gap-gutter-sm">
            <span class="material-symbols-outlined text-[18px] text-light-error shrink-0 mt-0.5" aria-hidden="true">error</span>
            <p class="font-body text-body-sm text-light-on-error-container" data-design-text-token="body-sm">
              <?= $lookupError ?>
            </p>
          </div>
        <?php endif; ?>
        </article>
      </div>
    </section>

    <!-- Choose a Service Grid -->
    <section id="services" aria-labelledby="services-title" class="flex flex-col gap-gutter-lg">
      <div class="flex flex-col gap-gutter-xs">
        <h2 id="services-title" class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Choose a service</h2>
        <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Select your role to continue to driver payment or traffic police issuance.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
        <!-- Pay a Challan Card -->
        <a href="driver_login.php" class="group h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm hover:border-light-primary hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-all duration-state-change ease-state-change flex flex-col justify-between gap-gutter-lg">
          <div class="flex flex-col gap-gutter-md">
            <header class="flex items-start justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Pay a challan</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">For drivers &amp; vehicle owners</p>
              </div>
              <span class="inline-flex items-center justify-center w-11 h-11 rounded bg-light-secondary-container text-light-on-secondary-container shrink-0">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">payments</span>
              </span>
            </header>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Sign in with your driver credentials to look up an outstanding challan, verify violation details, and complete payment via card.
            </p>
          </div>
          <div class="flex items-center gap-gutter-xs text-light-primary font-label text-label-lg pt-gutter-sm border-t border-light-outline-variant">
            <span data-design-text-token="label-lg">Continue to driver login</span>
            <span class="material-symbols-outlined text-[18px] transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
          </div>
        </a>

        <!-- Issue a Challan Card -->
        <a href="police_login.php" class="group h-full bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg shadow-sm hover:border-light-primary hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-all duration-state-change ease-state-change flex flex-col justify-between gap-gutter-lg">
          <div class="flex flex-col gap-gutter-md">
            <header class="flex items-start justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs">
                <h3 class="font-headline text-headline-sm text-light-on-surface" data-design-text-token="headline-sm">Issue a challan</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">For traffic police officers</p>
              </div>
              <span class="inline-flex items-center justify-center w-11 h-11 rounded bg-light-surface-container text-light-primary shrink-0">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">assignment_add</span>
              </span>
            </header>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Sign in to the officer portal to verify a driver&#39;s license number and record a new traffic violation notice with vehicle RC details.
            </p>
          </div>
          <div class="flex items-center gap-gutter-xs text-light-primary font-label text-label-lg pt-gutter-sm border-t border-light-outline-variant">
            <span data-design-text-token="label-lg">Continue to police login</span>
            <span class="material-symbols-outlined text-[18px] transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
          </div>
        </a>
      </div>
    </section>

    <!-- Standard Traffic Penalty Schedule -->
    <section aria-labelledby="penalties-title" class="flex flex-col gap-gutter-md">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-sm">
        <div class="flex flex-col gap-gutter-xs">
          <h2 id="penalties-title" class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Violation schedule</h2>
          <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Traffic violations and their penalties in Indian rupees.</p>
        </div>
      </div>

      <!-- COMPONENT: table-standard -->
      <div class="w-full overflow-x-auto bg-light-surface-container-lowest border border-light-outline-variant rounded-md">
        <table class="w-full text-left border-collapse">
          <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
            <tr>
              <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">
                <span data-design-text-token="label-md">Rule code</span>
              </th>
              <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">
                <span data-design-text-token="label-md">Violation</span>
              </th>
              <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant text-right">
                <span data-design-text-token="label-md">Penalty</span>
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant">
            <?php
            if (!$rules): ?>
              <tr><td colspan="3" class="px-gutter-md py-3">
                <?= $rules === null ? 'The violation schedule is temporarily unavailable.' : 'No violations listed.' ?>
              </td></tr>
            <?php else: foreach ($rules as $rule): ?>
              <tr class="hover:bg-light-surface-container-low/60 transition-colors duration-state-change">
                <td class="px-gutter-md py-3.5 font-mono text-mono-md text-light-on-surface tabular-nums">
                  <?= htmlspecialchars($rule['RULE_NO'], ENT_QUOTES, 'UTF-8') ?>
                </td>
                <td class="px-gutter-md py-3.5 font-body text-body-md text-light-on-surface">
                  <?= htmlspecialchars(trim($rule['NAME'] ?? 'Unspecified'), ENT_QUOTES, 'UTF-8') ?>
                </td>
                <td class="px-gutter-md py-3.5 font-label text-label-lg text-light-on-surface text-right tabular-nums">
                  <?= $rule['PENALTY'] === null ? 'Not specified' : '&#8377;' . number_format($rule['PENALTY']) ?>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </section>

  </main>

  <!-- Shared App Footer -->
  <footer class="bg-light-inverse-surface text-light-inverse-on-surface border-t border-light-outline-variant">
    <div class="max-w-[1120px] mx-auto px-gutter-md md:px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <p class="font-headline text-title-md text-light-inverse-on-surface" data-design-text-token="title-md">Traffic Police</p>
          <p class="font-body text-body-sm text-light-inverse-on-surface/80" data-design-text-token="body-sm">Drive safe and be safe.</p>
        </div>
        <div class="flex flex-wrap items-center gap-gutter-lg">
          <a href="index.php" class="font-label text-label-md text-light-inverse-on-surface/90 hover:text-light-inverse-on-surface" data-design-text-token="label-md">Home</a>
          <a href="driver_login.php" class="font-label text-label-md text-light-inverse-on-surface/90 hover:text-light-inverse-on-surface" data-design-text-token="label-md">Pay challan</a>
          <a href="police_login.php" class="font-label text-label-md text-light-inverse-on-surface/90 hover:text-light-inverse-on-surface" data-design-text-token="label-md">Issue challan</a>
        </div>
      </div>
      <div class="pt-gutter-md border-t border-light-outline/30 flex items-center justify-between">
        <p class="font-body text-body-sm text-light-inverse-on-surface/75" data-design-text-token="body-sm">© Traffic Police</p>
      </div>
    </div>
  </footer>

  <script>
    (function () {
      var menuBtn = document.getElementById('mobile-menu-btn');
      var mobileNav = document.getElementById('mobile-nav');
      if (menuBtn && mobileNav) {
        menuBtn.addEventListener('click', function () {
          var isHidden = mobileNav.hasAttribute('hidden');
          if (isHidden) {
            mobileNav.removeAttribute('hidden');
            menuBtn.setAttribute('aria-expanded', 'true');
          } else {
            mobileNav.setAttribute('hidden', '');
            menuBtn.setAttribute('aria-expanded', 'false');
          }
        });
      }

    })();
  </script>


</body></html>