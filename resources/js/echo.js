import Echo from "laravel-echo";
import Pusher from "pusher-js";
window.Pusher = Pusher;


window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: true ?
        import.meta.env.VITE_REVERB_PORT : 80,
    wssPort: true ?
        import.meta.env.VITE_REVERB_PORT : 443,
    forceTLS: (
        true ?
        import.meta.env.VITE_REVERB_SCHEME : 'https') === 'https',
    enabledTransports: ['ws', 'wss']
})