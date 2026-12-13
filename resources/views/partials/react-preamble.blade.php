@php
    $viteDevUrl = \Illuminate\Support\Facades\Vite::isRunningHot()
        ? rtrim((string) file_get_contents(public_path('hot')))
        : '';
@endphp

@if ($viteDevUrl !== '')
    {{-- React Fast-Refresh preamble: only @vitejs/plugin-react's transformIndexHtml normally
         injects this, but Laravel serves the HTML from PHP, so it never runs in dev mode. --}}
    <script type="module">
        import { injectIntoGlobalHook } from "{{ $viteDevUrl }}/@react-refresh";
        injectIntoGlobalHook(window);
        window.$RefreshReg$ = () => {};
        window.$RefreshSig$ = () => (type) => type;
    </script>
@endif