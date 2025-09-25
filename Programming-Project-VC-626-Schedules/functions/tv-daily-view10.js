//Variables used later to check if Delivery Schedule Card still exists with regards to Modal View
let currentDeliveryId = null;
let deliveryCheckInterval = null;

////////////////////////////////////

//Fetch update data

// Refresh ETA and Time Schedule every 20 seconds
function fetchData() {
    updateScheduleData();
    updateSiteList();
    updateSupplierList();
}

fetchData(); // Run immediately
setInterval(fetchData, 20000); // Then every 20 seconds

////////////////////////////////////////////////

//Fetch Functions called at the beginning of this file 

function updateScheduleData() {
    // Update ETA container
    fetch('functions/dailyETAScheduleView.php')
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch ETA data');
            return response.text();
        })
        .then(newData => {
            const etaContainer = document.getElementById('ETA-data-container');
            if (etaContainer.innerHTML.trim() !== newData.trim()) {
                etaContainer.innerHTML = newData;
            }
        })
        .catch(error => {
            console.error('Error fetching ETA data:', error);
        });

    // Update schedule columns
    fetch('functions/dailyTimeScheduleView.php')
        .then(response => {
            if (!response.ok) throw new Error('Failed to fetch Time Schedule data');
            return response.text();
        })
        .then(newData => {
            const scheduleContainer = document.getElementsByClassName('schedule-columns')[0];
            if (scheduleContainer.innerHTML.trim() !== newData.trim()) {
                scheduleContainer.innerHTML = newData;
            }
        })
        .catch(error => {
            console.error('Error fetching Time Schedule data:', error);
        });
}


function updateSiteList() {
    fetch('functions/displaySiteModalOptions.php')
        .then(res => {
            if (!res.ok) throw new Error('Failed to fetch site list');
            return res.text();
        })
        .then(optionsHTML => {
            const siteSelect = document.getElementById('site');
            const currentValue = siteSelect.value; // store current selection
            siteSelect.innerHTML = optionsHTML;
            siteSelect.value = currentValue; // re-select previous if still available
        })
        .catch(err => console.error('Error updating site list:', err));
}

function updateSupplierList() {
    fetch('functions/displaySupplierModalOptions.php')
        .then(res => {
            if (!res.ok) throw new Error('Failed to fetch supplier list');
            return res.text();
        })
        .then(optionsHTML => {
            const supplierSelect = document.getElementById('supplier');
            const currentValue = supplierSelect.value;
            supplierSelect.innerHTML = optionsHTML;
            supplierSelect.value = currentValue;
        })
        .catch(err => console.error('Error updating supplier list:', err));
}

//////////////////////////////////////////////////////////

//For Viewing Event Details


// Handle modal open for ETAschedule-card OR TimeSchedule-card
// Listen for clicks anywhere in the body, and filter clicks using closest()
const eventModal = document.querySelector(".eventModal");

document.body.addEventListener("click", function (event) {
    const target = event.target.closest(".ETAschedule-card, .TimeSchedule-card");

    if (!target) return; // ends if does not hit 'target'

    const deliveryId = target.dataset.id;

    if (!deliveryId) {
        console.warn("No deliveryId found on clicked schedule card.");
        return;
    }

    openDeliveryDetailsModal(deliveryId); //open detailed view

});

    // Fetch full delivery info and populate modal using the ID
function openDeliveryDetailsModal(deliveryId) {
    fetch(`functions/displayEventModalDetailsByID.php?id=${encodeURIComponent(deliveryId)}`)
        .then(res => { //'res' is 'response'
            if (!res.ok) {
                throw new Error("Failed to fetch delivery details");
            }
            return res.json(); //json was echoed in the displayEventModalDetailsByID.php file
        })
        .then(data => {
            if (data.error) { //will check if there is a property called 'error' that was outputted from the displayEventModalDetailsByID.php file
                alert("This delivery has been deleted.");
                closeModal();
                return;
            }

            currentDeliveryId = deliveryId; // set current deliveryID of selected Schedule

            startDeliveryExistenceCheck(currentDeliveryId); // Start checking if Schedule is deleted every 5 seconds

            // Fill modal inputs fields in Event Detailed View
            const values = {
                timeslot: data.timeslot, //value
                eta: data.formatted_ETA, //value
                materialName: data.item, //value
                site: data.site_name, //value
                quantity: data.quantity, //value
                status: data.status, //value
                deliveryDate: data.delivery_date, //value

                supplier: data.supplier_name, //value
                siteManager: data.site_manager, //value
                siteManagerPhone: data.site_contact, //value
            };

            //for details that are just text, NOT input fields
            const textContents = {
                supplierPhone: data.phone_integer, //textContent
                supplierEmail: data.email, //textContent
                initialCreatorName: data.initial_creator_name,
                initialCreatorEmail: data.initial_creator_email
            };

            //binds values into key/value pairs.  eg. timeslot (key): Afternoon (value).
            Object.entries(values).forEach(([id, value]) => {
                const input = document.getElementById(id); //get the element by the id. eg 'timeslot', in the html file, and assigns that into the input
                if (input) input.value = value; //if there is an input (previously discovered by line 80 above), then assign the value in that input field.
            });

            Object.entries(textContents).forEach(([id, value]) => {
                const input = document.getElementById(id); //get the element by the id. eg 'timeslot', in the html file, and assigns that into the input
                if (input) input.textContent = value; //if there is an input (previously discovered by line 80 above), then assign the value in that input field.
            });

            /// for initially displaying the Address of a site based on getSiteAddress.php file
            if (data.site_name) {
                fetch(`functions/getSiteAddress.php?site_name=${encodeURIComponent(data.site_name)}`)
                    .then(response => response.text())
                    .then(address => { //address is defined in getSiteAddress.php file
                        document.getElementById('siteAddress').textContent = address;
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        document.getElementById('siteAddress').textContent = 'Error fetching address';
                    });
            }

            // for initially displaying the Supplier Related Details based on getSupplierDetails.php file
            if (data.supplier_name) {
                fetch(`functions/getSupplierDetails.php?name=${encodeURIComponent(data.supplier_name)}`)
                    .then(response => response.json())
                    .then(info => {
                        if (info.error) {
                            console.error('Supplier info error:', info.error);
                            document.getElementById('supplierPhone').textContent = 'Error';
                            document.getElementById('supplierEmail').textContent = 'Error';
                        } else {
                            document.getElementById('supplierPhone').textContent = info.phone || '';
                            document.getElementById('supplierEmail').textContent = info.email || '';
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching supplier info:', error);
                        document.getElementById('supplierPhone').textContent = 'Error';
                        document.getElementById('supplierEmail').textContent = 'Error';
                    });
            }

            toggleETA(); //Toggle ETA if status is 'BEING DELIVERED', full function specified below

            // Show the modal by displaying it as a 'block'
            document.querySelector(".eventModal").style.display = "block";
        })
        .catch(err => {
            console.error("Error fetching delivery details:", err);
        });
}


//close Event Details View
document.addEventListener("DOMContentLoaded", function () {
    const closeBtn = document.querySelector(".closeEventDetails");

    // Close the modal by displaying as 'none'
    closeBtn?.addEventListener("click", () => {
        closeModal();
    });

    // If user clicks anywhere that isnt 'event' then it will close the modal.
    // 'event' here is defined as the 'eventModal', thus clicking anywhere that isnt the 'eventModal' will close the modal
    window.addEventListener("click", (event) => {
        if (event.target === eventModal) {
            closeModal();
        }
    });
});


///////////////////////////////////////////////////

//Toggle ETA in Modal

//assign element ids to a constant
const statusSelect = document.getElementById("status");
const etaContainer = document.getElementById("etaContainer");

//if status is 'BEING DELIVERED' then display ETA div container
//else do not display ETA div container
function toggleETA() {
    if (statusSelect.value === "BEING DELIVERED") {
        etaContainer.style.display = "block";
    } else {
        etaContainer.style.display = "none";
    }
}

// Add change event listener
statusSelect.addEventListener("change", toggleETA); //upon the status element being changed, the toggleETA function is called.

///////////////////////////////////////////////////

//Display associated Address based on selected option AFTER initial displaying.

document.getElementById('site').addEventListener('change', function () {
    const siteName = this.options[this.selectedIndex].text; // Or use `value` if it's the site name

    if (siteName) {
        fetch(`functions/getSiteAddress.php?site_name=${encodeURIComponent(siteName)}`)
            .then(response => response.text())
            .then(address => {
                document.getElementById('siteAddress').textContent = address;
            })
            .catch(error => {
                console.error('Error fetching address:', error);
                alert("Failed to fetch address data.");;
            });
    } else {
        document.getElementById('siteAddress').textContent = '';
    }
});

/////////////////////////////////////////////////


//Display associated Supplier information based on selected option AFTER initial displaying.

document.getElementById("supplier").addEventListener("change", function () {
    const supplierName = this.value;

    //if there is no supplier name
    if (!supplierName) {
        // Clear fields if no selection
        document.getElementById("supplierPhone").textContent = "";
        document.getElementById("supplierEmail").textContent = "";
        return;
    }


    //if there is a supplier name found
    fetch(`functions/getSupplierDetails.php?name=${encodeURIComponent(supplierName)}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert(data.error);
                document.getElementById("supplierPhone").textContent = "";
                document.getElementById("supplierEmail").textContent = "";
            } else {
                document.getElementById("supplierPhone").textContent = data.phone || "";
                document.getElementById("supplierEmail").textContent = data.email || "";
            }
        })
        .catch(error => {
            console.error("Fetch error:", error);
            alert("Failed to fetch supplier data.");
        });
});

////////////////////////////////////////////////////////////////////////////////////////

//Function to check if Schedule is deleted whilst a Modal/Detailed Event View is open

function startDeliveryExistenceCheck(deliveryId) {

    if (!deliveryId) {
        console.warn("startDeliveryExistenceCheck called without a valid delivery ID.");
        return;
    }

    // Clear any previous interval first
    if (deliveryCheckInterval) {
        clearInterval(deliveryCheckInterval);
    }

    deliveryCheckInterval = setInterval(() => {
        fetch(`functions/displayEventModalDetailsByID.php?id=${encodeURIComponent(deliveryId)}`)
            .then(res => {
                if (!res.ok) {
                    throw new Error("Delivery no longer exists");
                }
                return res.json();
            })
            .then(data => {
                if (!data.exists) {
                    alert("This delivery has been deleted. 1");
                    closeModal();
                }
            })
            .catch(err => {
                console.warn("Delivery check failed or deleted:", err);
                alert("This delivery has been deleted or is no longer accessible.");
                closeModal();
            });
    }, 5000); // Check every 5 seconds
}


///////////////////////////////////////////////////////////

//Function to Close Modal

function closeModal() {
    const modal = document.querySelector(".eventModal");
    modal.style.display = "none";
    currentDeliveryId = null;

    if (deliveryCheckInterval) {
        clearInterval(deliveryCheckInterval);
        deliveryCheckInterval = null;
    }
}

