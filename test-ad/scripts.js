(function () {
    var adId = 3;
    var apiBase = "https://localhost/api";
    var container = document.querySelector('[data-ad-id="' + adId + '"]');

    if (!container) {
        return;
    }

    function sendEvent(endpoint) {
        var url = apiBase + "/advertisements/" + adId + "/" + endpoint;
        if (navigator.sendBeacon) {
            navigator.sendBeacon(url);
        } else {
            fetch(url, { method: "POST", keepalive: true });
        }
    }

    sendEvent("impression");

    var image = container.querySelector("img");
    if (image) {
        image.addEventListener("click", function () {
            sendEvent("click");
        });
    }
})();