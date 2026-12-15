<x-layouts.app title="Overview">
    <div class="sp-content-heading">
        <div>
            <p class="sp-eyebrow">Shared foundation</p>
            <h2>Good day, development team</h2>
            <p class="sp-lede">The Space Pass shell is connected to the approved Laravel database foundation.</p>
        </div>
        <x-status-badge tone="success">Foundation ready</x-status-badge>
    </div>

    <div class="sp-kpi-grid">
        @foreach($catalog as $item)
            <x-kpi-card :label="$item['label']" :value="$item['value']" />
        @endforeach
        <x-kpi-card label="Live requests" value="0" />
    </div>

    <div class="sp-content-grid">
        <x-card title="What is available" description="Phase 2 shared pieces that later features will reuse.">
            <div class="sp-check-list">
                <div><span class="sp-check">✓</span><span>Responsive authenticated-layout shell</span></div>
                <div><span class="sp-check">✓</span><span>Reusable cards, badges, buttons, and empty states</span></div>
                <div><span class="sp-check">✓</span><span>Real reference catalog counts from MySQL</span></div>
                <div><span class="sp-check">✓</span><span>Asia/Manila application timezone baseline</span></div>
            </div>
        </x-card>

        <x-card title="Module status" description="Feature workflows remain intentionally outside Phase 2.">
            <div class="sp-module-list">
                <div><span>Accounts and authorization</span><x-status-badge>Next phase</x-status-badge></div>
                <div><span>Requests and availability</span><x-status-badge>Later phase</x-status-badge></div>
                <div><span>Approvals and signatures</span><x-status-badge>Later phase</x-status-badge></div>
            </div>
        </x-card>
    </div>

    <x-card title="Reference catalog" description="Seeded approved reference records; no demonstration personnel or credentials were created." class="sp-table-card">
        <div class="sp-table-wrap">
            <table class="sp-table">
                <thead><tr><th scope="col">Catalog</th><th scope="col">Records</th><th scope="col">State</th></tr></thead>
                <tbody>
                    @foreach($catalog as $item)
                        <tr><td>{{ $item['label'] }}</td><td>{{ $item['value'] }}</td><td><x-status-badge tone="success">Seeded</x-status-badge></td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
</x-layouts.app>
