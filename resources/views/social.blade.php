{{-- Use the portal's shared menu and footer. --}}
@extends('layouts.portal')

{{-- Set the browser tab title. --}}
@section('title', 'Social Media')


@section('content')
    <h1>Social Media</h1>

    <section class="card">
        @if ($facebookUrl = config('social.facebook'))
        <iframe
                title="UCC Facebook timeline"
                src="https://www.facebook.com/plugins/page.php?href={{ rawurlencode($facebookUrl) }}&amp;tabs=timeline&amp;width=320&amp;height=450"
                width="320"
                height="450"
                style="max-width: 100%; border: 0;"
                loading="lazy">
            </iframe>


        <a href="{{ $facebookUrl }}">
        <img src="{{ asset('images/facebook.png') }}"
         alt="Open UCC on Facebook"
         width="32"
         height="32">
        </a>
    @endif
        @if ($instagramUrl = config('social.instagram'))
        <h2>Instagram</h2>

        <blockquote
        class="instagram-media"
        data-instgrm-permalink="https://www.instagram.com/p/Dfw8i0Al7w4/">
        <a href="https://www.instagram.com/p/Dfw8i0Al7w4/">
            View UCC’s Spring 2027 registration post on Instagram
        </a>
    </blockquote>

<script async src="https://www.instagram.com/embed.js"></script>
    <a href="{{ $instagramUrl }}">
        <img src="{{ asset('images/instagram.png') }}"
             alt="Open UCC on Instagram" width="32" height="32">
    </a>
        @endif

        @if ($xUrl = config('social.x'))
        <a class="twitter-timeline" data-height="450" href="{{ $xUrl }}">
        View UCC posts on X
        </a><script async src="https://platform.twitter.com/widgets.js"></script>
    <a href="{{ $xUrl }}">
        <img src="{{ asset('images/twitter.png') }}"
             alt="Open UCC on X" width="32" height="32">
        </a>
        @endif

    </section>


@endsection
