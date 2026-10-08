const synth = window.speechSynthesis;
function backbutton() {
    history.back();
}
function backbuttonHome() {
    window.open("./MobileIndex.html", "_self");
}

function backbuttonBNS() {
    window.open("./MobileIndexBNS.html", "_self");
}

function backbuttonBNSS() {
    window.open("./MobileIndexBNSS.html", "_self");
}

function backbuttonBSA() {
    window.open("./MobileIndexBSA.html", "_self");
}

function backbuttonChapter(urldata) {
    var url = window.location.href;
    var fragment = url.split("#")[1];
    if (fragment == null) {
        if (url.includes('BNS')) {
            window.open("./MobileIndexBNS.html", "_self");
        }
        if (url.includes('BNSS')) {
            window.open("./MobileIndexBNSS.html", "_self");
        }
        if (url.includes('BSA')) {
            window.open("./MobileIndexBSA.html", "_self");
        }
    }
    else {
        window.open(urldata + url.split("#")[1], "_self");
    }
    if (synth.speaking) {
        synth.cancel();
    }
}
function onloadpage() {
    var url = window.location.href;
    var strId = url.split("#")[1];
    if (strId !== null && strId !== undefined) {
        document.getElementById(strId).style.backgroundColor = "#FFD580";
    }
}

function onloadpageChapter() {
    const url = window.location.href;
    const parts = url.split("#");
    var strId = parts[1];
    if (strId !== null && strId !== undefined) {
        var parentSpan = document.getElementById(strId);
        if (parentSpan) {
            for (var i = 0; i < parentSpan.childNodes.length; i++) {
                var childNode = parentSpan.childNodes[i];
                if (childNode.nodeType === 1 && childNode.tagName.toLowerCase() === 'p') {
                    childNode.style.backgroundColor = "#FFD580";
                }
            }
        }
        document.getElementById("rightBar").style.display = "flex";
        if (parts[0].includes('BNS')) {
            document.getElementById("idPrint").onclick = function () {
                printDiv(strId, "Act: Bharatiya Nyaya Sanhita (BNS), 2023 & Section : " + strId);
            };
        }
        if (parts[0].includes('BNSS')) {
            document.getElementById("idPrint").onclick = function () {
                printDiv(strId, "Act: Bharatiya Nagarik Suraksha Sanhita (BNSS), 2023 & Section : " + strId);
            };
        }
        if (parts[0].includes('BSA')) {
            document.getElementById("idPrint").onclick = function () {
                printDiv(strId, "Act: Bharatiya Sakshya Adhiniyam (BSA), 2023 & Section : " + strId);
            };
        }
        document.getElementById("idspeaker").onclick = function () {
            readParagraph(strId);
        };
    }
    else {
        document.getElementById("rightBar").style.display = "none";
    }
    
}
function scrollFunction() {
    if (document.body.scrollTop > 380 || document.documentElement.scrollTop > 380) {
        stepdataid.className = 'stepsafter';
    } else {
        stepdataid.className = 'steps';
    }
}
function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
    if (synth.speaking) {
        synth.cancel();
    }
}

function searchPrevious() {
    var curCount = parseInt(document.getElementById('curCount').innerHTML);
    if (curCount == 0) {
        document.getElementById('searchButtonID').disabled = false;
    }
    var searchTerm = document.getElementById('searchInput').value;
    window.find(searchTerm, false, true);
    if (curCount > 0) {
        curCount--;
        document.getElementById('curCount').innerHTML = curCount;
        document.getElementById('searchButtonID').disabled = true;
    }
    if (synth.speaking) {
        synth.cancel();
    }
}

function searchNext() {
    var searchInputID = document.getElementById('searchInput');
    var searchTerm = searchInputID.value;

    if (searchTerm.length > 0) { 
        searchAndCount();
        var curCount = parseInt(document.getElementById('curCount').innerHTML);
        if (curCount > 0) {
            document.getElementById('searchButtonID').disabled = true;
        } else {
            document.getElementById('searchButtonID').disabled = false;
        }
        setTimeout(() => {
            window.find(searchTerm);
        },400)
    }
    if (synth.speaking) {
        synth.cancel();
    }
}

function searchAndCount() {
    var searchTerm = document.getElementById('searchInput').value;
    var textToSearch = document.body.innerText || document.body.textContent;
    var searchExp = new RegExp(searchTerm, 'gi');
    var matches = textToSearch.match(searchExp);
    if (matches) {
        var curCount = parseInt(document.getElementById('curCount').innerHTML);
        if (curCount < matches.length) {
            curCount++; 
            document.getElementById('curCount').innerHTML = curCount;
        }
        document.getElementById('totalCount').innerHTML = matches.length;
    } else {
        document.getElementById('totalCount').innerHTML = "0";
        document.getElementById('curCount').innerHTML = "0";
    }
}

function printDiv(id, strHeading) {
    var content = document.getElementById(id).innerHTML;
    var printWindow = window.open('', '', 'height=400,width=800');
    printWindow.document.write('<html><head><title>Print</title><style>.steps { text-align: center; font-weight: bold; }</style></head><body><br /><br /><div class="steps">' + strHeading + '</div><br /><br />');
    printWindow.document.write(content);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
    if (synth.speaking) {
        synth.cancel();
    }
}

function showSearchBar() {
    var searchBar = document.getElementById('search-container');
    searchBar.style.display = 'block';
}

function toggleSearchBar() {
    document.getElementById('searchInput').value = '';
    document.getElementById('totalCount').innerHTML = "0";
    document.getElementById('curCount').innerHTML = "0";
    var searchBar = document.getElementById('search-container');
    if (searchBar.style.display === 'none') {
        searchBar.style.display = 'block';
    } else {
        searchBar.style.display = 'none';
    }
    document.getElementById('searchButtonID').disabled = false;
}

function handleKeyPress() {
    let elem = document.getElementById('searchButtonID');
    elem.disabled = false;

    elem.addEventListener("keydown", function (event) {
        if(event.key === 'Enter'){
            searchNext();
        }
    });

}

function resetSearch(){
    document.getElementById('searchButtonID').disabled = false;
    document.getElementById('searchInput').value = '';
    document.getElementById('totalCount').innerHTML = "0";
    document.getElementById('curCount').innerHTML = "0";
}

function readParagraph(id, speed) {
    const paragraphToRead = document.getElementById(id).textContent;
    if (synth.speaking) {
        synth.cancel();
    }
    if ('speechSynthesis' in window) {
        const utterance = new SpeechSynthesisUtterance(paragraphToRead);
        utterance.lang = "en";
        utterance.rate = speed || 1.0;
        const voices = synth.getVoices();
        const indianAccentVoice = findIndianAccentVoice(voices);
        if (indianAccentVoice) {
            utterance.voice = indianAccentVoice;
        }
        synth.speak(utterance);
    }
}
function findIndianAccentVoice(voices) {
    return voices.find(voice => voice.name.includes("Indian") || voice.name.includes("India"));
}
function StopReading() {
    if (synth.speaking) {
        synth.cancel();
    }
}