// "Create" page: switch between the post form and the story form.
$('#post').click(function () {
    $("#post-form").show();
    $("#story-form").hide();
    $("#story").prop("checked", false);
    $("#post").prop("checked", true);
});
$('#story').click(function () {
    $("#post-form").hide();
    $("#story-form").show();
    $("#post").prop("checked", false);
    $("#story").prop("checked", true);
});

$("#story-form").hide();
