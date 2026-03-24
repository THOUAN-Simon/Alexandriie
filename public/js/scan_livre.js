
let dict_occurence = {};
let max_occurences = -1;
let code_trouve_max_occurence = -1;

function start_quagga(){
    dict_occurence = {};
    max_occurences = -1;
    code_trouve_max_occurence = -1;
    Quagga.init({
        inputStream: {
            name: "Live",
            type: "LiveStream",
            target: document.querySelector('#scanner'),
            constraints: {
                facingMode: "environment"
            }
        },
        locator: {
            patchSize: "medium",
            halfSample: true
        },
        decoder: {
            readers: [
                "ean_reader",
                "ean_8_reader",
            ]
        },
        locate: true
    }, function(err) {
        if (err) {
            console.error(err);
            return;
        }
        console.log("Initialisation terminée, démarrage du scanner");
        Quagga.start();
        console.log("Quagga started ");
        
        const canvas = document.querySelector('#scanner canvas.drawingBuffer');
        if (canvas) {
            const width = canvas.width;
            const height = canvas.height;
            console.log("Taille vidéo d'après canvas :", width, height);

            const scanner = document.getElementById("scanner");
            scanner.style.aspectRatio = `${width} / ${height}`;
        }

    });
}
Quagga.onProcessed(result => {
    const drawingCtx = Quagga.canvas.ctx.overlay;
    const drawingCanvas = Quagga.canvas.dom.overlay;

    if (result) {
        drawingCtx.clearRect(0, 0, drawingCanvas.width, drawingCanvas.height);

        if (result.boxes) {
            result.boxes
                .filter(box => box !== result.box)
                .forEach(box => {
                    Quagga.ImageDebug.drawPath(box, { x: 0, y: 1 }, drawingCtx, {
                        color: "green",
                        lineWidth: 2
                    });
                });
        }

        if (result.box) {
            Quagga.ImageDebug.drawPath(result.box, { x: 0, y: 1 }, drawingCtx, {
                color: "blue",
                lineWidth: 2
            });
        }

        if (result.codeResult && result.codeResult.code) {
            Quagga.ImageDebug.drawPath(result.line, { x: 'x', y: 'y' }, drawingCtx, {
                color: 'red',
                lineWidth: 3
            });
        }
    }
});

Quagga.onDetected(data => {
    console.log("Code-barres détecté :", data.codeResult.code);
    document.getElementById('result').innerText = "Code détecté : " + data.codeResult.code;
    let code_res = data.codeResult.code;
    //Add the result to the array.
    if(!dict_occurence[code_res]){
        dict_occurence[code_res] = 0;
    }
    dict_occurence[code_res] += 1;
    console.log(dict_occurence)
    if(dict_occurence[code_res] > max_occurences){
        max_occurences = dict_occurence[code_res];
        code_trouve_max_occurence = code_res;
    }

    document.getElementById('result').innerText = "Code détecté : " + code_trouve_max_occurence;

    document.getElementById('text-book-isbn-contain').setAttribute("value",code_trouve_max_occurence);
    // Optionnel : Arrêter après détection
    // Quagga.stop();
    function stop_quagga(){
        Quagga.stop()
    }
});
