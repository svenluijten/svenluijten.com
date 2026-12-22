/** A year of clippings that scrolls sideways (see links/index.blade.php). Works without this script, just less tidily. */
class ClippingStrip extends HTMLElement {
    connectedCallback() {
        this.strip = this.querySelector('.clippings');
        this.controls = this.querySelector('[data-controls]');

        this.strip.addEventListener('scroll', () => this.updateControls(), { passive: true });
        this.controls.addEventListener('click', (event) => {
            const button = event.target.closest('button');
            if (!button) return;

            this.strip.scrollBy({
                left: button.dataset.direction * this.strip.clientWidth * 0.75,
                behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
            });
        });

        this.observer = new ResizeObserver(() => {
            this.closeGaps();
            this.updateControls();
        });
        this.observer.observe(this.strip);

        document.fonts.ready.then(() => this.closeGaps());
    }

    disconnectedCallback() {
        this.observer.disconnect();
    }

    /** Pulls each clipping in the lower lane up to whatever is right above it, which CSS grid can't do by itself. */
    closeGaps() {
        const bottom = (el) => el.offsetTop + el.offsetHeight;
        const upper = [...this.strip.querySelectorAll('[data-lane="1"]')];
        const laneBottom = Math.max(...upper.map(bottom));

        this.strip.querySelectorAll('[data-lane="2"]').forEach((clipping) => {
            // 12px of slack, because the scraps stick out from their sheets.
            const above = upper.filter((other) => other.offsetLeft < clipping.offsetLeft + clipping.offsetWidth + 12
                && other.offsetLeft + other.offsetWidth + 12 > clipping.offsetLeft);

            clipping.style.marginTop = above.length ? `${Math.max(...above.map(bottom)) - laneBottom}px` : '';
        });
    }

    updateControls() {
        const end = this.strip.scrollWidth - this.strip.clientWidth;
        const [newer, older] = this.controls.children;

        this.controls.hidden = end < 2;
        newer.setAttribute('aria-disabled', this.strip.scrollLeft < 2);
        older.setAttribute('aria-disabled', this.strip.scrollLeft > end - 2);
    }
}

customElements.define('clipping-strip', ClippingStrip);

export default ClippingStrip;
