(function($) {
    'use strict';

    $(document).ready(function() {
        // Auto Height Adjustment
        $('.embed-anything-elementor-auto-height iframe').each(function() {
            const iframe = this;
            iframe.addEventListener('load', function() {
                try {
                    const height = iframe.contentWindow.document.body.scrollHeight + 'px';
                    iframe.style.height = height;
                } catch (e) {
                    iframe.style.height = '500px'; // Default height if cross-origin
                }
            });
        });

        // Auto-Refresh
        $('iframe[data-refresh-interval]').each(function() {
            const interval = parseInt($(this).data('refresh-interval')) * 1000;
            if (interval > 0) {
                const iframe = this;
                const originalSrc = iframe.src;
                setInterval(() => {
                    try {
                        if (iframe.contentWindow) {
                            iframe.contentWindow.location.reload();
                        } else {
                            // Fallback for cross-origin: reload by resetting src
                            iframe.src = originalSrc + '?t=' + new Date().getTime(); // Append timestamp to force reload
                        }
                    } catch (e) {
                        console.log('Refresh failed: ', e);
                        iframe.src = originalSrc + '?t=' + new Date().getTime(); // Fallback reload
                    }
                }, interval);
            }
        });

        // Lazy Load with Placeholder
        $('iframe[data-placeholder]').each(function() {
            const placeholder = $(this).data('placeholder');
            const src = $(this).attr('src');
            $(this).removeAttr('src').css('background-image', `url(${placeholder})`);
            const observer = new IntersectionObserver(entries => {
                if (entries[0].isIntersecting) {
                    $(this).attr('src', src).css('background-image', 'none');
                    observer.disconnect();
                }
            });
            observer.observe(this);
        });
    });
})(jQuery);