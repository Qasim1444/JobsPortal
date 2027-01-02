<script>
document.addEventListener('click', async function (event) {
    const likeButton = event.target.closest('[data-like-url]');
    if (likeButton) {
        if (likeButton.disabled) return;
        likeButton.disabled = true;
        try {
            const response = await fetch(likeButton.dataset.likeUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '', 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            if (!response.ok) throw new Error('Like failed');
            const result = await response.json();
            likeButton.classList.toggle('is-liked', result.liked);
            likeButton.setAttribute('aria-pressed', result.liked ? 'true' : 'false');
            likeButton.querySelector('.like-label').textContent = result.liked ? 'Liked' : 'Like';
            likeButton.querySelector('.like-count').textContent = result.count;
        } catch (error) {
            window.alert('Could not update your like. Please try again.');
        } finally {
            likeButton.disabled = false;
        }
        return;
    }
    const shareButton = event.target.closest('[data-share-url]');
    if (shareButton) {
        const url = shareButton.dataset.shareUrl;
        try {
            if (navigator.share) await navigator.share({ title: shareButton.dataset.shareTitle, url });
            else { await navigator.clipboard.writeText(url); shareButton.innerHTML = '<i class="fa fa-check" aria-hidden="true"></i> Link copied'; }
        } catch (error) {
            if (error.name !== 'AbortError') window.prompt('Copy this article link:', url);
        }
    }
    const replyButton = event.target.closest('[data-reply-to]');
    if (replyButton) {
        const parentField = document.querySelector('#comment-parent-id');
        const replyNote = document.querySelector('#replying-to');
        parentField.value = replyButton.dataset.replyTo;
        replyNote.hidden = false;
        replyNote.querySelector('span').textContent = replyButton.dataset.replyName;
        document.querySelector('#comment-body').focus();
    }
});
document.addEventListener('click', function (event) {
    if (event.target.closest('[data-cancel-reply]')) {
        document.querySelector('#comment-parent-id').value = '';
        document.querySelector('#replying-to').hidden = true;
    }
});
</script>
