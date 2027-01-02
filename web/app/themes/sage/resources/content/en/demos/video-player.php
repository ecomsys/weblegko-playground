<?php

return [
    'prose' => [
        'p1' => 'Video Player is a media component from the <strong>Addons</strong> category. It wraps the native video element with poster, caption tracks, aspect options and playback events. It works with any video URL and has no third-party player dependency.',
    ],
    'examples' => [
        'basic' => [
            'title' => 'Video with poster and caption',
            'description' => 'Pass <code>src</code>, <code>poster</code> and <code>type</code> (for example <code>video/mp4</code> or <code>video/webm</code>). Native browser controls handle play, seek, volume, fullscreen and keyboard shortcuts.',
            'note' => 'The demo uses a local WebM file in the theme public folder.',
        ],
        'tracks' => [
            'title' => 'Caption tracks',
            'description' => 'Pass <code>tracks</code> with <code>src</code>, <code>kind</code>, <code>srclang</code>, <code>label</code> and optional <code>default</code>. The track is rendered inside the video element.',
            'note' => 'The demo caption track is a local WebVTT file in the theme public folder.',
        ],
        'no-controls' => [
            'title' => 'Without controls and playback events',
            'description' => 'Set <code>controls="false"</code> to hide native controls; clicking the video then toggles play and pause. Events <code>ui-video-play</code>, <code>ui-video-pause</code>, <code>ui-video-ended</code>, <code>ui-video-ready</code> and <code>ui-video-error</code> report the player state.',
            'note' => 'Autoplay usually requires <code>muted</code> in modern browsers.',
        ],
    ],
    'api' => [
        'x-ui::video-player' => [
            'description' => 'renders a native video player with poster, tracks and events.',
            'props' => [
                'class' => 'Custom Tailwind classes merged with the root classes.',
                'src' => 'Video URL.',
                'poster' => 'Optional poster image URL.',
                'type' => 'MIME type for the source element.',
                'autoplay' => 'Starts playback automatically.',
                'muted' => 'Mutes audio.',
                'loop' => 'Restarts playback at the end.',
                'controls' => 'Shows native video controls.',
                'playsinline' => 'Prevents fullscreen playback on iOS.',
                'preload' => 'Native preload hint: none, metadata or auto.',
                'title' => 'Optional title used as the accessible label.',
                'caption' => 'Optional caption below the player.',
                'tracks' => 'Caption tracks with src, kind, srclang, label and default.',
                'aspect' => 'Frame aspect: video, square, wide or auto.',
                'label' => 'Accessible label that overrides title.',
            ],
            'events' => [
                'ui-video-play' => 'Dispatched on play. Detail: { src, currentTime, duration, muted, paused }.',
                'ui-video-pause' => 'Dispatched on pause. Same detail payload.',
                'ui-video-ended' => 'Dispatched when playback ends. Same detail payload.',
                'ui-video-ready' => 'Dispatched on loadedmetadata. Same detail payload.',
                'ui-video-error' => 'Dispatched on video error. Same detail payload.',
            ],
            'slots' => [
                '—' => 'No slots.',
            ],
            'notes' => '<p>Requests to the video URL are made by the browser. With <code>controls="false"</code>, clicking the video toggles playback, but there is no custom seek bar or volume control.</p>',
        ],
    ],
];
