(function () {

    const widget = document.getElementById("draggableWidget");
    const handle = document.getElementById("jatayuDragHandle");
    const minimize = document.getElementById("jatayuMinimizeButton");
    const body = document.getElementById("jatayuWidgetBody");

    if (!widget || !handle) return;

    let isDragging = false;
    let offsetX = 0;
    let offsetY = 0;

    // Drag functionality
    handle.addEventListener("mousedown", function (e) {

        if (window.isWidgetDisabled) return;

        if (e.target.closest("button")) return;

        const rect = widget.getBoundingClientRect();

        isDragging = true;

        offsetX = e.clientX - rect.left;
        offsetY = e.clientY - rect.top;

        widget.style.right = "auto";
        widget.style.bottom = "auto";
        widget.style.left = rect.left + "px";
        widget.style.top = rect.top + "px";

        e.preventDefault();
    });

    document.addEventListener("mousemove", function (e) {

        if (!isDragging) return;

        const rect = widget.getBoundingClientRect();

        let left = e.clientX - offsetX;
        let top = e.clientY - offsetY;

        left = Math.max(
            0,
            Math.min(left, window.innerWidth - rect.width)
        );

        top = Math.max(
            0,
            Math.min(top, window.innerHeight - rect.height)
        );

        widget.style.left = left + "px";
        widget.style.top = top + "px";
    });

    document.addEventListener("mouseup", function () {
        isDragging = false;
    });

    // Minimize / Expand
    if (minimize && body) {

        minimize.addEventListener("click", function () {

            const collapsed = body.style.display === "none";

            body.style.display = collapsed ? "" : "none";

            this.innerHTML = collapsed
                ? '<i class="fa fa-minus"></i>'
                : '<i class="fa fa-plus"></i>';

            this.title = collapsed ? "Minimize" : "Expand";

        });
    }

})();