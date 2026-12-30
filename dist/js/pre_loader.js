function start_loader() {
    if (!document.getElementById('preloader')) {
        var div = document.createElement('div');
        div.id = 'preloader';
        document.body.insertBefore(div, document.body.firstChild);
    }
}
function end_loader() {
    var el = document.getElementById('preloader');
    if (el && el.parentNode) {
        el.parentNode.removeChild(el);
    }
}
(function () {
    document.addEventListener('DOMContentLoaded', end_loader);
    window.addEventListener('load', end_loader);
    setTimeout(end_loader, 3500);
})();
