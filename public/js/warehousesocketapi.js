function getProductQuantity(productId, branchID, callback) {
    const socket = new WebSocket("wss://websocket.hiims.in/socket");
    socket.onopen = () => {
        console.log("Connected to WebSocket");

        // Test message send
        socket.send(JSON.stringify({
            product_id: productId,
            branch_id: branchID
        }));
    };

    socket.onmessage = (event) => {
        let data = JSON.parse(event.data);
        if (data.result && data.result.status === true) {
            socket.close(); // ← stop further emissions immediately
            callback(data.result);
        } else {
            callback(null);
        }
    };
    socket.onclose = () => {
        console.log("Disconnected");
        callback(null);
    };

    socket.onerror = (error) => {
        console.error("Error:", error);
        callback(null);
    };
}

function getProductQuantityAPI(productId, branchID, callback) {
    fetch('https://warehouse.hiims.in/api/hiimss-stock', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            product_id: productId,
            branch_id: branchID
        })
    })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            callback(data);
        })
        .catch(error => {
            console.error('Error:', error);
            callback(null);
        });
}

function getProductQuantityMultiple(productIds, branchID) {

    return new Promise(function(resolve, reject) {

        getProductQuantityMultipleAPI(productIds, branchID)
            .then(function(response) {
                resolve(response);
            })
            .catch(function(error) {
                reject(error);
            });

    });

    return new Promise(function(resolve) {

        const socket = new WebSocket("wss://websocket.hiims.in/socket");

        let isResolved = false;

        socket.onopen = () => {

            console.log("Connected to WebSocket");

            socket.send(JSON.stringify({
                product_ids: productIds,
                branch_id: branchID
            }));
        };

        socket.onmessage = (event) => {

            try {

                const data = JSON.parse(event.data);

                console.log("WebSocket Multiple Response:", data);

                if (data.result && data.result.status === true) {

                    if (isResolved) return;

                    isResolved = true;

                    socket.close();

                    resolve(data.result);

                } else {

                    if (isResolved) return;

                    isResolved = true;

                    socket.close();

                    getProductQuantityMultipleAPI(
                        productIds,
                        branchID
                    ).then(resolve);

                }

            } catch (error) {

                console.error("WebSocket response error:", error);

                if (isResolved) return;

                isResolved = true;

                socket.close();

                getProductQuantityMultipleAPI(
                    productIds,
                    branchID
                ).then(resolve);
            }
        };

        socket.onerror = (error) => {

            console.error("WebSocket Error:", error);

            if (isResolved) return;

            isResolved = true;

            getProductQuantityMultipleAPI(
                productIds,
                branchID
            ).then(resolve);
        };

        socket.onclose = () => {

            console.log("Disconnected");

            if (isResolved) return;

            isResolved = true;

            getProductQuantityMultipleAPI(
                productIds,
                branchID
            ).then(resolve);
        };

    });
}

function getProductQuantityMultipleAPI(productIds, branchID) {

    // return fetch('http://172.22.3.230:8000/api/product/getProductQuantties', {
    return fetch('https://warehouse.hiims.in/api/product/getProductQuantties', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            product_ids: productIds,
            branch_id: branchID
        })
    })
    .then(response => response.json())
    .then(data => {

        console.log("Multiple API Response:", data);

        return data;

    })
    .catch(error => {

        console.error('API Error:', error);

        return null;

    });
}

/* function getProductQuantityMultiple(productIds, branchID, callback) {

    const socket = new WebSocket("wss://websocket.hiims.in/socket");
    let isResolved = false;
    socket.onopen = () => {

        console.log("Connected to WebSocket");

        socket.send(JSON.stringify({
            product_ids: productIds,
            branch_id: branchID
        }));
    };

    socket.onmessage = (event) => {

        try {
            let data = JSON.parse(event.data);

            console.log("WebSocket Multiple Response:", data);

            if (data.result && data.result.status === true) {

                if (isResolved) return;
                isResolved = true;

                socket.close();
                callback(data.result);
            } else {

                if (isResolved) return;
                isResolved = true;

                socket.close();
                // WebSocket did not return valid data
                getProductQuantityMultipleAPI(productIds, branchID, callback);
            }

        } catch (error) {

            console.error("WebSocket response parse error:", error);

            if (isResolved) return;
            isResolved = true;

            socket.close();
            getProductQuantityMultipleAPI(productIds, branchID, callback);
        }
    };

    socket.onclose = () => {

        console.log("Disconnected");

        if (isResolved) return;
        isResolved = true;

        // WebSocket failed/closed without response
        getProductQuantityMultipleAPI(productIds, branchID, callback);
    };

    socket.onerror = (error) => {

        console.error("WebSocket Error:", error);

        if (isResolved) return;
        isResolved = true;

        getProductQuantityMultipleAPI(productIds, branchID, callback);
    };
} */

/* function getProductQuantityMultipleAPI(productIds, branchID, callback) {
    // Dummy response
    const dummyResponse = {
        status: true,
        data: [
            {
                product_id: "2324",
                quantity: 0
            }
        ]
    };

    // Simulate API delay
    callback(dummyResponse);
    return;
    fetch('https://warehouse.hiims.in/api/hiimss-stock-multiple', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            product_ids: productIds,
            branch_id: branchID
        })
    })
        .then(response => response.json())
        .then(data => {
            console.log(data);
            callback(data);
        })
        .catch(error => {
            console.error('Error:', error);
            callback(null);
        });
} */