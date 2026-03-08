jQuery(function ($) {

    $('.bx-like, .bx-dislike').on('click', function () {

        const container = $(this).closest('.bx-vote');
        const postId = container.data('post');
        const type = $(this).hasClass('bx-like') ? 'like' : 'dislike';
        const button = $(this);

        const voteKey = 'bx_vote_' + postId;

        if (localStorage.getItem(voteKey)) {
            alert('You already voted on this post.');
            return;
        }

        $.post(bxVote.ajaxurl, {
            action: 'bx_vote',
            post: postId,
            type: type
        }, function (response) {

            if (type === 'like') {
                button.find('span').text(response.likes);
            }

            if (type === 'dislike') {
                button.find('span').text(response.dislikes);
            }

            localStorage.setItem(voteKey, type);

        });

    });

});