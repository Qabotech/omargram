// Story bar + full-screen story viewer (home page only).
// Shared behaviour (likes, comments, read-more, share) lives in main.js.
var currentScrollPos = 0;
var clicks = 0;
var story = $(".story");
let temp = 0;
$("#stories .fa-angle-right").click(function () {
    currentScrollPos = $(".stories").scrollLeft();
    $(".stories").scrollLeft(currentScrollPos + 400);
    $("#stories .fa-angle-left").show();
});
$("#stories .fa-angle-left").hide();
$("#stories .fa-angle-left").click(function () {
    currentScrollPos = $(".stories").scrollLeft();
    $(".stories").scrollLeft(currentScrollPos - 400);
    if (currentScrollPos <= 400) {
        $("#stories .fa-angle-left").hide();
    }
    else {
        $("#stories .fa-angle-left").show();
    }
});
$("body > .overlay").hide();
$("#stories .story").click(function () {
    $(this).toggleClass("full");
    $(".story").hide();
    $("nav").hide();
    $("#stories i").toggleClass("full");
    $("#stories").toggleClass("full");
    $("body > .overlay").show();
});
function wrapSameClassElements(klass) {
    const classes = $('[class*="' + klass + '"]').map(function () {
        return $(this).attr('class').split(' ').filter(c => c.startsWith(klass))[0];
    }).get();
    const uniqueClasses = [...new Set(classes)];

    uniqueClasses.forEach(cls => {
        const clsElements = $('.' + cls);
        clsElements.each(function (index) {
            if (index > 0) {
                if ($(this).hasClass("story")) {
                    $(this).addClass('sub-story');
                }
            }

        });
    });
}
wrapSameClassElements("s-id")

function storyDone() {
    $("#stories i").toggleClass("full");
    $("body > .overlay").hide();
    for (let i = 0; i < story.length; i++) {
        $(story[i]).removeClass("full");
    }
    $(".story").show();
    $(".sub-story").hide();
    wrapSameClassElements("s-id")
    $("nav").show();
    temp = 0;
}
$("body > .overlay").click(storyDone);
$("#stories .fa-angle-right").click(function () {
    if ($(this).hasClass("full") == true) {
        for (let i = 0; i < story.length; i++) {
            if ($(story[i]).hasClass("full") == true) {
                temp = i;
                $(story[i]).removeClass("full");
            }
        }
        if ((temp + 1) <= (story.length - 1)) {
            $(story[temp + 1]).addClass("full");
            console.log(temp + "2");
        }
        if (temp == (story.length - 1)) {
            storyDone();
        }
    }
});
$("#stories .fa-angle-left").click(function () {
    if ($(this).hasClass("full") == true) {
        for (let i = 0; i < story.length; i++) {
            if ($(story[i]).hasClass("full") == true) {
                temp = i;
                $(story[i]).removeClass("full");
            }
        }
        console.log(temp + "1");
        if ((temp - 1) <= (story.length - 1)) {
            $(story[temp - 1]).addClass("full");
            console.log(temp + "2");
        }
        if (temp == (story.length - 1)) {
            storyDone();
        }
    }
});
