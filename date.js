const apiKey = 'AIzaSyDYf7wrSpdBJL6tHrs5oa8FaqtMY_mf_zo'; // Replace with your API key
const sheetId = '14AloKDsCKSOShB_boWcWpcy9w_AZBRSM0CxlFPOPTK0'; // Replace with your Google Sheet ID
const range = 'Sheet1!A1:E10'; // Replace with your range

async function fetchSheetData() {
    const url = `https://sheets.googleapis.com/v4/spreadsheets/${sheetId}/values/${range}?key=${apiKey}`;
    try {
        const response = await fetch(url);
        const data = await response.json();
        console.log('Data from API:', data); // Debugging line

        if (data.values) {
            populateTable(data.values);
        } else {
            console.error('No data found in the specified range.');
        }
    } catch (error) {
        console.error('Error fetching Google Sheet data:', error);
    }
}

function populateTable(data) {
    // AWS Dates
    const awsdate1 = document.querySelector('.awsdate1');
    if (awsdate1) awsdate1.innerHTML = data[1][1] || 'N/A';

    const awsdate2 = document.querySelector('.awsdate2');
    if (awsdate2) awsdate2.innerHTML = data[1][2] || 'N/A';

    const awsdate3 = document.querySelector('.awsdate3');
    if (awsdate3) awsdate3.innerHTML = data[1][3] || 'N/A';

    // ASM Dates
    const asmdate1 = document.querySelector('.asmdate1');
    if (asmdate1) asmdate1.innerHTML = data[2][1] || 'N/A';

    const asmdate2 = document.querySelector('.asmdate2');
    if (asmdate2) asmdate2.innerHTML = data[2][2] || 'N/A';

    const asmdate3 = document.querySelector('.asmdate3');
    if (asmdate3) asmdate3.innerHTML = data[2][3] || 'N/A';
}

// Fetch data on page load
fetchSheetData();
