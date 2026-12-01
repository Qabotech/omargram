// Shared front-end behaviour for every page.
// Needs jQuery and window.OMARGRAM.baseUrl (printed by app/views/head.php).
(function ($) {
    'use strict';

    var BASE = (window.OMARGRAM && window.OMARGRAM.baseUrl) || '/';

    // Any element with data-href behaves like a link (profile header on a post, story author, ...)
    $(document).on('click', '[data-href]', function () {
        window.location.href = $(this).data('href');
    });

    // "Mehr Lesen" for long post descriptions
    $('.post .description p').each(function () {
        var maxLength = 150;
        var text = $(this).text();
        if (text.length > maxLength) {
            var trimmedText = text.substr(0, maxLength);
            $(this).text(trimmedText + '... ');
            var readMore = $("<a href=''>Mehr Lesen</a>");
            readMore.click(function (event) {
                event.preventDefault();
                if ($(this).text() === 'Mehr Lesen') {
                    $(this).text('Weniger Lesen');
                    $(this).prev().text(text);
                } else {
                    $(this).text('Mehr Lesen');
                    $(this).prev().text(trimmedText + '... ');
                }
            });
            $(this).after(readMore);
        }
    });

    // Comment form is hidden until the comment icon is clicked
    $('.comment-form').hide();
    $(document).on('click', '.toggle-comments', function () {
        $($(this).data('target')).toggle();
    });

    // Like / unlike: the server decides (toggle) and returns the real state + counter
    $(document).on('click', '.like-post', function () {
        var $icon = $(this);
        var postId = $icon.data('post-id');
        if ($icon.data('busy')) {
            return;
        }
        $icon.data('busy', true);

        $.ajax({
            url: BASE + 'actions/like.php',
            type: 'POST',
            dataType: 'json',
            data: { postId: postId }
        }).done(function (res) {
            $icon.toggleClass('liked fa-solid', !!res.liked)
                 .toggleClass('unliked fa-regular', !res.liked);
            $('#like-count-' + postId).text(res.likes);
        }).fail(function (xhr) {
            if (xhr.status === 401) {
                window.location.href = BASE + 'sys/';
            }
        }).always(function () {
            $icon.data('busy', false);
        });
    });

    // Share: copy the link to the post, then open it
    function copyToClipboard(text, done) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done, done);
            return;
        }
        var tempInput = document.createElement('input');
        tempInput.setAttribute('value', text);
        document.body.appendChild(tempInput);
        tempInput.select();
        try { document.execCommand('copy'); } catch (e) { /* ignore */ }
        document.body.removeChild(tempInput);
        done();
    }

    $(document).on('click', '.share-post', function () {
        var link = $(this).data('url');
        copyToClipboard(link, function () {
            window.location.href = link;
        });
    });
})(jQuery);
