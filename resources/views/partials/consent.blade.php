@php
    $consent = json_decode(request()->cookie('consent', '{}'), true) ?: [];
    $hasCurrentConsent = ($consent['v'] ?? null) === config('analytics.policy_version');
@endphp
<section id="cc" class="cookie-bar" role="dialog" aria-label="Cookie preferences" aria-modal="false" @if($hasCurrentConsent) hidden @endif>
    <p>Your privacy matters. Essential cookies keep this site working. Optional analytics help us understand which properties people explore. You can choose whether to allow optional cookies.</p>
    <form id="cc-form" method="post" action="{{ route('consent.store', [], false) }}">
        @csrf
        <div id="cc-more" hidden>
            <label class="check-field"><input type="checkbox" checked disabled> Essential</label>
            @foreach(['analytics','preference','marketing'] as $category)
                <label class="check-field"><input type="hidden" name="{{ $category }}" value="0"><input type="checkbox" name="{{ $category }}" value="1" id="cc-{{ $category }}" @checked($hasCurrentConsent && !empty($consent[$category]))> {{ ucfirst($category) }}</label>
            @endforeach
            <button type="submit" value="save">Save choices</button>
        </div>
        <p id="cc-error" role="alert" hidden></p>
        <div class="cookie-actions">
            <button type="submit" name="choice" value="all">Accept all</button>
            <button class="secondary" type="submit" name="choice" value="none">Reject optional</button>
            <button class="secondary" id="cc-manage" type="button" aria-expanded="false" aria-controls="cc-more">Manage</button>
        </div>
    </form>
    <noscript>
        <p>To choose individual categories, enable JavaScript. You can still accept or reject optional cookies above.</p>
    </noscript>
</section>
<script>
(() => {
    const box = document.getElementById('cc');
    const form = document.getElementById('cc-form');
    const more = document.getElementById('cc-more');
    const manage = document.getElementById('cc-manage');
    const error = document.getElementById('cc-error');
    const state = @json((object) $consent);
    const categories = ['analytics', 'preference', 'marketing'];
    let analyticsEnabled = Boolean(@json($hasCurrentConsent) && state.analytics);
    let saving = false;
    const post = (url, data) => fetch(url, {
        method: 'POST', credentials: 'same-origin', keepalive: true,
        headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': form.elements._token.value},
        body: JSON.stringify(data)
    });
    window.track = (event, data = {}) => {
        if (!analyticsEnabled) return;
        return post(@json(route('tracking.store', [], false)), {event, url: location.href, referrer: document.referrer, ...data}).catch(() => {});
    };
    const trackElement = (element) => window.track(element.dataset.track || element.dataset.trackLoad, {
        property_id: element.dataset.property, category: element.dataset.category, purpose: element.dataset.purpose
    });
    const trackPage = () => {
        window.track('page_view');
        document.querySelectorAll('[data-track-load]').forEach(trackElement);
    };
    document.addEventListener('click', (event) => {
        const target = event.target.closest('[data-track]');
        if (target) trackElement(target);
        if (event.target.closest('#cc-open')) {
            categories.forEach((key) => document.getElementById('cc-' + key).checked = Boolean(state[key]));
            box.hidden = false;
            manage.focus();
        }
    });
    manage.addEventListener('click', () => {
        more.hidden = !more.hidden;
        manage.setAttribute('aria-expanded', String(!more.hidden));
    });
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (saving) return;
        const choice = event.submitter?.value;
        const choices = Object.fromEntries(categories.map((key) => [
            key, choice === 'all' || (choice === 'save' && document.getElementById('cc-' + key).checked)
        ]));
        saving = true;
        error.hidden = true;
        try {
            const response = await post(form.action, choices);
            if (!response.ok) {
                if (response.status === 419) throw new Error('Your session expired. Refresh the page and try again.');
                throw new Error('Could not save your choices. Please try again.');
            }
            const wasEnabled = analyticsEnabled;
            Object.assign(state, choices);
            analyticsEnabled = choices.analytics;
            box.hidden = true;
            more.hidden = true;
            manage.setAttribute('aria-expanded', 'false');
            if (analyticsEnabled && !wasEnabled) trackPage();
        } catch (failure) {
            error.textContent = failure.message === 'Your session expired. Refresh the page and try again.'
                ? failure.message : 'Could not save your choices. Check your connection and try again.';
            error.hidden = false;
        } finally {
            saving = false;
        }
    });
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', trackPage);
    else trackPage();
})();
</script>
