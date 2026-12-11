
/*
    Product Management System

    Frontend: HTML, CSS, JavaScript
    Backend: PHP
    Database: MySQL

    1. Get HTML elements
    2. Calculate total
    3. Load products from database
    4. Create and update products
    5. Clear inputs
    6. Display products
    7. Delete product
    8. Delete all products
    9. Prepare product for update
    10. Search products
*/


// 1. Get HTML elements

let title = document.getElementById('title');
let price = document.getElementById('price');
let taxes = document.querySelector('#taxes');
let ads = document.querySelector('#ads');
let discount = document.querySelector('#discount');
let total = document.querySelector('#total');
let count = document.querySelector('#count');
let category = document.querySelector('#category');
let create = document.querySelector('#create');

let mood = 'create';
let tmp; // Stores the database ID of the product being updated


// 2. Calculate total

// Calculate the total in the browser while the user types.
// MySQL calculates the actual total when retrieving products.

function getTotal() {
    if (price.value != '') {
        let finalPrice = (+price.value + +taxes.value + +ads.value)
            - +discount.value;

        total.innerHTML = finalPrice;
        total.style.background = '#040';
    } else {
        total.innerHTML = '';
        total.style.background = 'rgb(147, 4, 4)';
    }
}

[price, ads, taxes, discount].forEach(function (ele) {
    ele.addEventListener('input', getTotal);
});


// 3. Load products from database

// Temporary array containing products retrieved from MySQL.

let dataP = [];

async function loadProducts() {

    // Send a GET request to retrieve all products.
    const response = await fetch("read.php");

    if (response.status === 401) {
        window.location.href = "login.html";
        return;
    }

    if (!response.ok) {
        console.log("failed to load products");
        return;
    }

    // Convert the JSON response into a JavaScript array.
    dataP = await response.json();

    // Display the retrieved products.
    showData();
}


// 4. Create and update products

create.onclick = async function () {

    // Collect product information from HTML inputs.
    let newP = {
        title: title.value,
        price: price.value,
        taxes: taxes.value || "0",
        ads: ads.value || "0",
        discount: discount.value || "0",
        category: category.value,
        count: count.value
    };

    // Client-side validation.
    if (
        newP.title != '' &&
        newP.price != '' &&
        newP.category != ''
    ) {

        if (mood === 'create') {

            // Count validation is only needed when creating products.
            if (newP.count < 1 || newP.count > 1000) {
                return;
            }

            // Send product data to PHP for insertion into MySQL.
            const response = await fetch("create.php", {
                method: "POST",
                body: new URLSearchParams(newP)
            });

            // Read and display the server response.
            const data = await response.text();

            // Stop if the server returns an unsuccessful status.
            if (!response.ok) {
                return;
            }

        } else {

            // Add the database ID of the product being updated.
            newP.id = tmp;

            // Send the updated product data to PHP.
            const response = await fetch("update.php", {
                method: "POST",
                body: new URLSearchParams(newP)
            });

            const data = await response.text();
            console.log(data);

            if (!response.ok) {
                return;
            }

            // Return to Create mode after a successful update.
            mood = 'create';
            create.innerHTML = 'Create';
            count.style.display = 'block';
        }

        // Clear inputs and retrieve the latest database products.
        clearData();
        await loadProducts();
    }
};


// 5. Clear inputs

function clearData() {
    title.value = '';
    price.value = '';
    taxes.value = '';
    ads.value = '';
    discount.value = '';
    total.innerHTML = '';
    count.value = '';
    category.value = '';
}


// 6. Display products

let table = document.querySelector('#tbody');

function showData() {

    // Refresh the total field and its background color.
    getTotal();

    // Clear the current table before displaying products.
    table.innerHTML = '';

    let deleteAllBtn = document.querySelector('#deleteAll');

    // Display the Delete All button if products exist.
    if (dataP.length > 0) {
        deleteAllBtn.innerHTML = `
            <td>
                <button onclick="deleteAll()">
                    Delete All (${dataP.length})
                </button>
            </td>
        `;
    } else {
        deleteAllBtn.innerHTML = '';
    }

    // Display products using their actual database IDs.
    for (let i = 0; i < dataP.length; i++) {
        table.innerHTML += `
            <tr>
                <td>${dataP[i].id}</td>
                <td>${dataP[i].title}</td>
                <td>${dataP[i].price}</td>
                <td>${dataP[i].taxes}</td>
                <td>${dataP[i].ads}</td>
                <td>${dataP[i].discount}</td>
                <td>${dataP[i].total}</td>
                <td>${dataP[i].category}</td>
                <td><button id="update" onclick="update(${i})">update</button></td>
                <td><button onclick="deleteData(${i})" id="delete">delete</button></td>
            </tr>
        `;
    }
}

// Retrieve products from MySQL when the page opens.
loadProducts();


// 7. Delete product

async function deleteData(i) {

    // Use the database ID, not the array index.
    const id = dataP[i].id;

    // Send the product ID to PHP for deletion.
    const response = await fetch("delete.php", {
        method: "POST",
        body: new URLSearchParams({ id: id })
    });

    const data = await response.text();
    console.log(data);

    if (!response.ok) {
        return;
    }

    // Retrieve the remaining products from MySQL.
    await loadProducts();
}


// 8. Delete all products

async function deleteAll() {

    // Ask the user for confirmation before deleting all products.
    if (!confirm("Are you sure you want to delete all products?")) {
        return;
    }

    // Request deletion of all products from MySQL.
    const response = await fetch("deleteAll.php", {
        method: "POST"
    });

    const data = await response.text();
    console.log(data);

    if (!response.ok) {
        return;
    }

    // Refresh the table after deletion.
    await loadProducts();
}


// 9. Prepare product for update

function update(i) {

    // Fill the input fields with the selected product's information.
    title.value = dataP[i].title;
    price.value = dataP[i].price;
    taxes.value = dataP[i].taxes;
    ads.value = dataP[i].ads;
    discount.value = dataP[i].discount;
    category.value = dataP[i].category;

    getTotal();

    // Count is not needed when updating an existing product.
    count.style.display = 'none';

    // Switch the button to Update mode.
    create.innerHTML = 'Update';
    mood = 'update';

    // Remember the product's actual database ID.
    tmp = dataP[i].id;

    // Scroll to the input fields.
    scroll({
        top: 0,
        behavior: 'smooth',
    });
}


// 10. Search products

let searchMood = 'title';
let search = document.querySelector('#search');

// Choose whether to search by title or category.

function getSearchMood(id) {
    search.focus();

    if (id == 'searchTitle') {
        searchMood = 'title';
    } else {
        searchMood = 'category';
    }

    search.placeholder = 'search by ' + searchMood;

    search.value = '';
    showData();
}


// Client-side search using products already retrieved from MySQL.
// No additional HTTP request is needed.

function searchData(value) {

    table.innerHTML = '';

    // Make the search case-insensitive.
    value = value.toLowerCase();

    for (let i = 0; i < dataP.length; i++) {

        if (
            (searchMood === 'title' &&
                dataP[i].title.toLowerCase().includes(value))
            ||
            (searchMood === 'category' &&
                dataP[i].category.toLowerCase().includes(value))
        ) {

            // Display only matching products.
            table.innerHTML += `
                <tr>
                    <td>${dataP[i].id}</td>
                    <td>${dataP[i].title}</td>
                    <td>${dataP[i].price}</td>
                    <td>${dataP[i].taxes}</td>
                    <td>${dataP[i].ads}</td>
                    <td>${dataP[i].discount}</td>
                    <td>${dataP[i].total}</td>
                    <td>${dataP[i].category}</td>
                    <td><button onclick="update(${i})">update</button></td>
                    <td><button onclick="deleteData(${i})">delete</button></td>
                </tr>
            `;
        }
    }
}
