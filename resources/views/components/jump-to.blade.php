{{-- $target: id of the section to show after the page opens. --}}
<script>
    // After the redirect back, bring the visitor to the form so they see the result.
    window.addEventListener('load', function () {
        var box = document.getElementById(@json($target));
        if (!box) return;
        var jump = function () { box.scrollIntoView({ block: 'start', behavior: 'instant' }); };
        jump();
        setTimeout(jump, 400);
    });
</script>
