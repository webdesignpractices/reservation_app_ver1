    @props(['toast'])
    @if(is_array($toast) && isset($toast['type'], $toast['message']))
        @php
            $type = \App\Enums\ToastType::tryFrom($toast['type'])?->value ?? 'info';
            $durationMs = (int) ($toast['durationMs'] ?? 3000);
        @endphp
        <div
            id="flash-toast"
            class="flash-toast"
            data-duration="{{ $durationMs }}"
            role="status"
            aria-live="polite"
            >
            <span class="flash-toast__message">{{ $toast['message']}}<span>
            <button type="button" class="flash-toast__close" aria-label="閉じる">×</button>        
        </div>
    @endif 
    <script>
        document.addEventListener('DOMContentLoaded' , () => {
            const toast = document.getElementById('flash-toast');
            if(!toast) return;

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    toast.classList.add('is-visible');
                });
            });

            const hideToast = () => {
                toast.classList.remove('is-visible');
                toast.classList.add('is-hiding');

                toast.addEventListener('transitionend', () => {
                    toast.remove();
                }, {once: true});
            };
            const closeBtn = toast.querySelector('.flash-toast__close');
            closeBtn?.addEventListener('click', hideToast);

            const timer = setTimeout(hideToast, 3000);

            toast.addEventListener('mouseenter', () => clearTimeout(timer) ,{once: true});

        });
    </script>