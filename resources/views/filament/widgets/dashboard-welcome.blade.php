
<div class="ign-dashboard-welcome">
    <div class="ign-dashboard-welcome-content">

        <div class="ign-dashboard-welcome-info">
            <div class="ign-dashboard-eyebrow">
                Ignition Edutech Admin
            </div>

            <h2>
                Welcome back, {{ auth()->user()->name ?? 'Admin' }}!
            </h2>

            <p>
                Here's an overview of your platform activity,
                performance and latest updates.
            </p>

            <div class="ign-dashboard-date">
                <svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 11h18"/>
                </svg>

                <span>{{ now()->format('l') }}</span>
                <span>·</span>
                <span>{{ now()->format('d F Y') }}</span>
            </div>
        </div>

        <div class="ign-dashboard-welcome-icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg"
                width="40"
                height="40"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M12 3l2.4 4.9 5.4.8-3.9 3.8.9 5.4-4.8-2.5-4.8 2.5.9-5.4-3.9-3.8 5.4-.8L12 3z"/>
                <path d="M19 16l1 2 2 1-2 1-1 2-1-2-2-1 2-1 1-2z"/>
            </svg>
        </div>

    </div>
</div>
