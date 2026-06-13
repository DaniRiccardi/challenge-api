const API_URL = '/productos';
const MAX_PRICE = 99999999.99;

let productEditingId = null;
let messageTimeout = null;

const productsBody = document.getElementById('productsBody');

const message = document.getElementById('message');
const listMessage = document.getElementById('listMessage');
const loader = document.getElementById('loader');

const productForm = document.getElementById('productForm');
const nameInput = document.getElementById('nombre');
const descriptionInput = document.getElementById('descripcion');
const priceInput = document.getElementById('precio');
const actionButton = document.getElementById('actionButton');

const btnNewProduct = document.getElementById('btnNewProduct');

function validateForm() {

    const name = nameInput.value.trim();
    const priceText = priceInput.value.trim();
    const price = Number(priceText);

    const priceEmpty = priceText === '';
    const invalidPrice = price <= 0 || price > MAX_PRICE;

    actionButton.disabled =
        name === '' ||
        priceEmpty ||
        invalidPrice;

    if (price > MAX_PRICE) {

    message.textContent = 'El precio no puede superar 99999999.99';
    message.className = 'error';

}
else if (
    message.textContent === 'El precio no puede superar 99999999.99'
) {

    clearMessage(message);

}
}

document.addEventListener('DOMContentLoaded', () => {
    loadProducts();
    validateForm();
});

function showMessage(element, text, type = 'success') {
    clearTimeout(messageTimeout);

    element.textContent = text;
    element.className = type;

    messageTimeout = setTimeout(() => {
        element.textContent = '';
        element.className = '';
    }, 3000);
}

function clearMessage(element) {
    element.textContent = '';
    element.className = '';
}

function showLoader() {
    loader.style.display = 'block';
}

function hideLoader() {
    loader.style.display = 'none';
}

async function loadProducts() {

    productForm.reset();
    productEditingId = null;

    try {

        showLoader();

        productsBody.innerHTML = '';

        clearMessage(listMessage);

        const response = await fetch(API_URL);

        if (!response.ok) {
            throw new Error('No se pudieron cargar los productos');
        }

        const products = await response.json();

        if (products.length === 0) {

            productsBody.innerHTML = `
                <tr>
                    <td colspan="5" class="empty-state">
                        No hay productos cargados
                    </td>
                </tr>
            `;

            return;
        }

        const html = products.map((product) => `
            <tr>
                <td><p>${product.nombre}</p></td>
                <td><p>${product.descripcion}</p></td>
                <td><p>$${product.precio}</p></td>
                <td><p>USD ${product.precio_usd}</p></td>
                <td>
                <div class="actions">
                    <button onclick="editProduct(${product.id})">
                        Editar
                    </button>

                    <button
                        class="btn-danger"
                        onclick="deleteProduct(${product.id})"
                    >
                        Borrar
                    </button>
                </div>
                </td>
            </tr>
        `).join('');

        productsBody.innerHTML = html;

    } catch (error) {

        productsBody.innerHTML = '';

        showMessage(
            listMessage,
            error.message,
            'error'
        );

    } finally {

        hideLoader();

    }
}

productForm.addEventListener('submit', async (event) => {
    event.preventDefault();

    const product = {
        nombre: nameInput.value,
        descripcion: descriptionInput.value,
        precio: Number(priceInput.value)
    };

    let method = 'POST';
    let url = API_URL;

    if (productEditingId) {
        method = 'PUT';
        url = `${API_URL}/${productEditingId}`;
    }

    try {
        const response = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(product)
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Error en la operación');
        }

        showMessage(message, data.message, 'success');

        productForm.reset();
        validateForm();
        productEditingId = null;
        actionButton.innerText = 'Guardar producto';

        loadProducts();

    } catch (error) {
        showMessage(message, error.message, 'error');
    }
});

async function deleteProduct(id) {
    if (!confirm('¿Eliminar producto?')) {
        return;
    }

    try {
        const response = await fetch(`${API_URL}/${id}`, {
            method: 'DELETE'
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'Error al eliminar producto');
        }

        showMessage(message, data.message, 'success');

        loadProducts();

    } catch (error) {
        showMessage(message, error.message, 'error');
    }
}

async function editProduct(id) {
    clearMessage(message);
    clearMessage(listMessage);

    btnNewProduct.style.display = 'inline-block';

    try {
        const response = await fetch(`${API_URL}/${id}`);

        const product = await response.json();

        if (!response.ok) {
            throw new Error(product.error || 'Error al obtener producto');
        }

        nameInput.value = product.nombre;
        descriptionInput.value = product.descripcion;
        priceInput.value = product.precio;

        productEditingId = id;
        actionButton.innerText = 'Editar producto';

        validateForm();

    } catch (error) {
        showMessage(message, error.message, 'error');
    }
}

function newProduct() {
    productForm.reset();
    nameInput.focus();
    productEditingId = null;
    actionButton.innerText = 'Guardar producto';
    btnNewProduct.style.display = 'none';
    validateForm();
    clearMessage(message);
}

nameInput.addEventListener('input', validateForm);
priceInput.addEventListener('input', validateForm);
descriptionInput.addEventListener('input', validateForm);