{{-- Use the portal's shared menu and footer. --}}
@extends('layouts.portal')

@section('title', 'Social Media')

@section('content')
    @php
        $facebookUrl = config('social.facebook');
        $instagramUrl = config('social.instagram');
        $xUrl = config('social.x');
    @endphp

    <h1>Social Media</h1>

    <section class="card social-feed">


        @if ($facebookUrl)
            <h2>Facebook</h2>
            <iframe
                title="UCC Facebook timeline"
                src="https://www.facebook.com/plugins/page.php?href={{ rawurlencode($facebookUrl) }}&amp;tabs=timeline&amp;width=320&amp;height=450"
                width="320"
                height="450"
                style="display: block; max-width: 100%; margin: 0 auto; border: 0;"
                loading="lazy">
            </iframe>
        @endif

        @if ($instagramUrl)
            <h2 style="margin-top: 32px; margin-bottom: 16px;">Instagram</h2>
            <div style="display: flex; justify-content: center;">
            <blockquote
                class="instagram-media"
                data-instgrm-permalink="https://www.instagram.com/p/Dfw8i0Al7w4/">
                <a href="https://www.instagram.com/p/Dfw8i0Al7w4/">
                    View UCC’s Spring 2027 registration post on Instagram
                </a>
            </blockquote>
        </div>
            <script async src="https://www.instagram.com/embed.js"></script>
        @endif

        @if ($xUrl)
            <h2>X</h2>
            <a class="twitter-timeline" data-height="450" href="{{ $xUrl }}">
                View UCC posts on X
            </a>
            <script async src="https://platform.twitter.com/widgets.js"></script>
        @endif
    </section>
@endsection