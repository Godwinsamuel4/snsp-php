
// Airports data handler
let airportsData = [];

// Load airports data from CSV
async function loadAirportsData() {
    try {
        const response = await fetch('attached_assets/airports_1758366907530.csv');
        const csvText = await response.text();
        const lines = csvText.split('\n');
        
        // Skip header row and parse CSV
        for (let i = 1; i < lines.length; i++) {
            const line = lines[i].trim();
            if (line) {
                // Parse CSV line (handle quoted fields)
                const matches = line.match(/("([^"]*)"|[^,]*)/g);
                if (matches && matches.length >= 6) {
                    const iata = matches[0].replace(/"/g, '');
                    const icao = matches[1].replace(/"/g, '');
                    const name = matches[2].replace(/"/g, '');
                    const country = matches[3].replace(/"/g, '');
                    const city = matches[4].replace(/"/g, '');
                    
                    if (iata && name && country && city) {
                        airportsData.push({
                            iata: iata,
                            icao: icao,
                            name: name,
                            country: country,
                            city: city,
                            displayText: `${name} (${iata}) - ${city}, ${country}`
                        });
                    }
                }
            }
        }
        
        console.log('Airports data loaded:', airportsData.length, 'airports');
        initializeAirportAutocomplete();
    } catch (error) {
        console.error('Error loading airports data:', error);
    }
}

// Initialize autocomplete for airport fields
function initializeAirportAutocomplete() {
    const fromInput = document.getElementById('from');
    const toInput = document.getElementById('to');
    
    if (fromInput) {
        setupAutocomplete(fromInput);
    }
    if (toInput) {
        setupAutocomplete(toInput);
    }
}

// Setup autocomplete for an input field
function setupAutocomplete(input) {
    let currentFocus = -1;
    
    input.addEventListener('input', function() {
        const val = this.value;
        closeAllLists();
        
        if (!val || val.length < 2) return false;
        
        currentFocus = -1;
        
        // Create autocomplete container
        const autocompleteList = document.createElement('div');
        autocompleteList.setAttribute('id', this.id + '-autocomplete-list');
        autocompleteList.setAttribute('class', 'autocomplete-items');
        this.parentNode.appendChild(autocompleteList);
        
        // Filter airports
        const matches = airportsData.filter(airport => 
            airport.name.toLowerCase().includes(val.toLowerCase()) ||
            airport.city.toLowerCase().includes(val.toLowerCase()) ||
            airport.country.toLowerCase().includes(val.toLowerCase()) ||
            airport.iata.toLowerCase().includes(val.toLowerCase())
        ).slice(0, 10); // Limit to 10 results
        
        // Create autocomplete items
        matches.forEach((airport, index) => {
            const item = document.createElement('div');
            item.classList.add('autocomplete-item');
            item.innerHTML = airport.displayText;
            
            item.addEventListener('click', function() {
                input.value = airport.displayText;
                input.setAttribute('data-iata', airport.iata);
                input.setAttribute('data-city', airport.city);
                input.setAttribute('data-country', airport.country);
                closeAllLists();
            });
            
            autocompleteList.appendChild(item);
        });
    });
    
    input.addEventListener('keydown', function(e) {
        const autocompleteList = document.getElementById(this.id + '-autocomplete-list');
        if (autocompleteList) {
            const items = autocompleteList.getElementsByClassName('autocomplete-item');
            
            if (e.keyCode === 40) { // Down arrow
                currentFocus++;
                addActive(items);
            } else if (e.keyCode === 38) { // Up arrow
                currentFocus--;
                addActive(items);
            } else if (e.keyCode === 13) { // Enter
                e.preventDefault();
                if (currentFocus > -1 && items[currentFocus]) {
                    items[currentFocus].click();
                }
            }
        }
    });
    
    function addActive(items) {
        if (!items) return false;
        removeActive(items);
        if (currentFocus >= items.length) currentFocus = 0;
        if (currentFocus < 0) currentFocus = items.length - 1;
        items[currentFocus].classList.add('autocomplete-active');
    }
    
    function removeActive(items) {
        for (let i = 0; i < items.length; i++) {
            items[i].classList.remove('autocomplete-active');
        }
    }
    
    function closeAllLists(except) {
        const items = document.getElementsByClassName('autocomplete-items');
        for (let i = 0; i < items.length; i++) {
            if (except !== items[i] && except !== input) {
                items[i].parentNode.removeChild(items[i]);
            }
        }
    }
    
    // Close lists when clicking outside
    document.addEventListener('click', function(e) {
        closeAllLists(e.target);
    });
}

// Load airports data when page loads
document.addEventListener('DOMContentLoaded', loadAirportsData);
