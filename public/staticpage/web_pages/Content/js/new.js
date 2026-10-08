// Created by Bravo 2 - 2024-03-03
// For the search box and allied functionality

let searchIndex = 0;
let searchText = '';
let searchMatches = [];
let previousSearchText = '';
let lastSearchedText = ''; // Variable to store the last searched text

function search() {
    const newSearchText = document.getElementById('searchInput').value.trim();

    // Check if the new search text is empty or the same as the previous one
    if (newSearchText === '') {
        document.getElementById('searchInput').focus(); // Move focus to the search input
        return; // Do not perform the search
    }

    if (newSearchText === lastSearchedText) {
        nextMatch(); // Move to the next match if the same keyword is being searched again
        return;
    }

    lastSearchedText = newSearchText;

    removeHighlight();
    searchIndex = 1; // Start search index from 1
    searchText = newSearchText;
    searchMatches = Array.from(document.body.innerText.matchAll(new RegExp(searchText, 'gi'))) || [];
    updateMatches();

    // Highlight the first match and scroll to it
    if (searchMatches.length > 0) {
        highlightMatch();
        const firstMatch = document.querySelector('.highlight');
        if (firstMatch) {
            firstMatch.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    }
}

function updateMatches() {
    if (searchMatches.length === 0) {
        document.getElementById('matches').textContent = 'No matches found';
    } else {
        // document.getElementById('matches').textContent = `Match ${searchIndex} of ${searchMatches.length}`;
        document.getElementById('matches').textContent = `${searchIndex}/${searchMatches.length}`;
    }
}    

function highlightMatch() {
    const regex = new RegExp(searchText, 'gi');
    const textNodes = getTextNodes(document.body);

    textNodes.forEach(node => {
        const matches = node.nodeValue.match(regex);
        if (matches) {
            const wrapper = document.createElement('span');
            wrapper.innerHTML = node.nodeValue.replace(regex, match => `<span class="highlight">${match}</span>`);
            node.parentNode.replaceChild(wrapper, node);
        }
    });

    // Highlight the currently focused match
    const highlightedElements = document.querySelectorAll('.highlight');
    highlightedElements[searchIndex - 1].classList.add('current');
}

function removeHighlight() {
    const highlightedElements = document.querySelectorAll('.highlight');
    highlightedElements.forEach(element => {
        const parent = element.parentNode;
        parent.replaceChild(document.createTextNode(element.textContent), element);
    });
}

function getTextNodes(element) {
    const textNodes = [];
    if (element.nodeType === Node.TEXT_NODE) {
        textNodes.push(element);
    } else {
        const children = element.childNodes;
        for (let i = 0; i < children.length; i++) {
            textNodes.push(...getTextNodes(children[i]));
        }
    }
    return textNodes;
}

function prevMatch() {
    if (searchMatches.length > 0) {
        removeHighlight();
        searchIndex = (searchIndex - 2 + searchMatches.length) % searchMatches.length + 1; // Adjusting index calculation
        updateMatches();
        highlightMatch();
        const currentHighlighted = document.querySelector('.current');
        if (currentHighlighted) {
            currentHighlighted.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    }
}

function nextMatch() {
    if (searchMatches.length > 0) {
        removeHighlight();
        searchIndex = (searchIndex % searchMatches.length) + 1;
        updateMatches();
        highlightMatch();
        const currentHighlighted = document.querySelector('.current');
        if (currentHighlighted) {
            currentHighlighted.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    }
}

// For scroll to top functionality
// Function to scroll to the top of the page
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth' // for smooth scrolling
    });
}

// Show/hide scroll to top button based on scroll position
window.addEventListener('scroll', function() {
    var scrollToTopBtn = document.getElementById("scrollToTopBtn");
    if (window.scrollY > 100) {
        scrollToTopBtn.style.display = "block";
    } else {
        scrollToTopBtn.style.display = "none";
    }
});