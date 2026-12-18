<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Icon extends Component
{
    public string $svg = '';

    private const PATHS = [
        'map' => '<path d="M9 20l-5.4 1.8A1 1 0 0 1 2.2 20.9V6.6a1 1 0 0 1 .7-1l5.4-1.8a1 1 0 0 1 .6 0l5.4 1.8 5.4-1.8a1 1 0 0 1 1.3 1v14.3a1 1 0 0 1-.7 1l-5.4 1.8a1 1 0 0 1-.6 0z"/><path d="M9 3.6v16.8M15 5.4v16.8"/>',
        'scroll' => '<path d="M6 3h9a2 2 0 0 1 2 2v13a2 2 0 0 0 2 2H8a2 2 0 0 1-2-2z"/><path d="M6 3a2 2 0 0 0-2 2v1h2M9 8h5M9 12h5"/>',
        'chip' => '<rect x="7" y="7" width="10" height="10" rx="2"/><path d="M10 2v3M14 2v3M10 19v3M14 19v3M2 10h3M2 14h3M19 10h3M19 14h3"/>',
        'check' => '<path d="M20 6L9 17l-5-5"/>',
        'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="M8.5 12.5l2.5 2.5 4.5-5"/>',
        'play' => '<path d="M8 5.5v13l11-6.5z" fill="currentColor" stroke="none"/>',
        'whatsapp' => '<path d="M20.5 11.6a8.4 8.4 0 0 1-12.4 7.4L3.5 20.5l1.6-4.5a8.4 8.4 0 1 1 15.4-4.4z"/><path d="M8.9 8.2c.3-.6.6-.6.9-.6h.7c.2 0 .5 0 .7.6l.8 1.9c.1.3 0 .5-.1.7l-.5.6c-.1.2-.3.4-.1.7a6 6 0 0 0 2.9 2.4c.3.1.5.1.7-.1l.6-.7c.2-.2.4-.2.7-.1l1.8.9c.3.1.5.3.5.5a2.4 2.4 0 0 1-1.7 2.2c-.6.2-1.4.2-2.3-.2a11 11 0 0 1-5.6-4.9c-.7-1.1-.8-2-.7-2.7a2.7 2.7 0 0 1 .7-1.5z"/>',
        'facebook' => '<path d="M14 9V7.2c0-.8.2-1.2 1.4-1.2H17V3h-2.6C11.7 3 11 4.5 11 6.6V9H9v3h2v9h3v-9h2.6l.4-3z" fill="currentColor" stroke="none"/>',
        'phone' => '<path d="M6.5 3h3l1.5 4-2 1.5a12 12 0 0 0 6.5 6.5l1.5-2 4 1.5v3a2.5 2.5 0 0 1-2.7 2.5A17.5 17.5 0 0 1 4 5.7 2.5 2.5 0 0 1 6.5 3z"/>',
        'youtube' => '<rect x="2.5" y="6" width="19" height="12" rx="4"/><path d="M10.5 9.5l4.5 2.5-4.5 2.5z" fill="currentColor" stroke="none"/>',
        'arrow' => '<path d="M15 6l-6 6 6 6"/>',
        'arrow-left' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'x' => '<path d="M6 6l12 12M18 6L6 18"/>',
        'user' => '<circle cx="12" cy="8" r="3.6"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/>',
        'book' => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 1 6.5 18H20v3H6.5A2.5 2.5 0 0 1 4 20.5z"/>',
        'video' => '<rect x="2.5" y="6" width="13" height="12" rx="2.5"/><path d="M15.5 11l6-3.5v9L15.5 13z"/>',
        'calendar' => '<rect x="3.5" y="5" width="17" height="16" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
        'star' => '<path d="M12 3.5l2.6 5.4 5.9.8-4.3 4.1 1.1 5.9L12 16.9l-5.3 2.8 1.1-5.9L3.5 9.7l5.9-.8z"/>',
        'logout' => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 8l-4 4 4 4M6 12h9"/>',
        'dashboard' => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.6"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.6"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.6"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.6"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M12 2.5v3M12 18.5v3M4.2 7l2.6 1.5M17.2 15.5l2.6 1.5M4.2 17l2.6-1.5M17.2 8.5l2.6-1.5"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'edit' => '<path d="M4 20h4l10-10-4-4L4 16z"/><path d="M14 6l4 4"/>',
        'trash' => '<path d="M4 7h16M9 7V4.5h6V7M6.5 7l1 13h9l1-13"/>',
        'home' => '<path d="M4 11l8-7 8 7v9H4z"/><path d="M9.5 20v-6h5v6"/>',
        'layers' => '<path d="M12 3l8 4.5-8 4.5-8-4.5z"/><path d="M4 12l8 4.5 8-4.5M4 16.5l8 4.5 8-4.5"/>',
        'chat' => '<path d="M20 12a7.5 7.5 0 0 1-11 6.6L4 20l1.4-4A7.5 7.5 0 1 1 20 12z"/>',
        'trophy' => '<path d="M8 4h8v4a4 4 0 0 1-8 0z"/><path d="M8 5H5v1.5A3.5 3.5 0 0 0 8.5 10M16 5h3v1.5A3.5 3.5 0 0 1 15.5 10M12 12v5M8.5 20h7"/>',
        'money' => '<rect x="2.5" y="6" width="19" height="12" rx="2.5"/><circle cx="12" cy="12" r="2.6"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7.5V12l3 2"/>',
        'pin' => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.6"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3.5 7l8.5 6 8.5-6"/>',
        'shield' => '<path d="M12 3l7 3v6c0 4.4-3 7.6-7 9-4-1.4-7-4.6-7-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'download' => '<path d="M12 4v11M7.5 11L12 15.5 16.5 11M5 19h14"/>',
        'eye' => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/>',
    ];

    public function __construct(public string $name = 'star', public ?string $class = null)
    {
        $this->svg = self::PATHS[$name] ?? self::PATHS['star'];
    }

    public function render()
    {
        return view('components.icon');
    }
}
