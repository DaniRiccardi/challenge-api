<?php

class ProductController
{
    private $productModel;
    private $precioDolar;
    private $maxPrecio = 99999999.99;

    public function __construct($productModel, $precioDolar)
    {
        $this->productModel = $productModel;
        $this->precioDolar = $precioDolar;
    }

    private function validarProducto($nombre, $precio)
    {
        if ($nombre === '' || $precio === '') {
            http_response_code(400);

            echo json_encode([
                'error' => 'Nombre y precio son obligatorios'
            ]);

            exit;
        }

        if (!is_numeric($precio) || $precio <= 0 || $precio > $this->maxPrecio) {
            http_response_code(400);

            echo json_encode([
                'error' => 'El precio debe ser mayor a 0 y no superar 99999999.99'
            ]);

            exit;
        }
    }

    public function index()
    {
        $productos = $this->productModel->getAll();

        foreach ($productos as &$producto) {
            $producto['precio_usd'] = round($producto['precio'] / $this->precioDolar, 2);
        }

        echo json_encode($productos);
        exit;
    }

    public function show($id)
    {
        $producto = $this->productModel->getById($id);

        if (!$producto) {
            http_response_code(404);

            echo json_encode([
                'error' => 'Producto no encontrado'
            ]);

            exit;
        }

        $producto['precio_usd'] = round($producto['precio'] / $this->precioDolar, 2);

        echo json_encode($producto);
        exit;
    }

    public function store()
    {
        $data = json_decode(
            file_get_contents('php://input'),
            true
        );

        $nombre = trim($data['nombre'] ?? '');
        $descripcion = trim($data['descripcion'] ?? '');
        $precio = $data['precio'] ?? '';

        $this->validarProducto($nombre, $precio);

        try {
            $id = $this->productModel->create(
                $nombre,
                $descripcion,
                $precio
            );

            http_response_code(201);

            echo json_encode([
                'message' => 'Producto creado correctamente',
                'id' => $id
            ]);

            exit;

        } catch (PDOException $e) {
            http_response_code(500);

            echo json_encode([
                'error' => 'No se pudo crear el producto'
            ]);

            exit;
        }
    }

    public function update($id)
    {
        $data = json_decode(
            file_get_contents('php://input'),
            true
        );

        $nombre = trim($data['nombre'] ?? '');
        $descripcion = trim($data['descripcion'] ?? '');
        $precio = $data['precio'] ?? '';

        $this->validarProducto($nombre, $precio);

        $producto = $this->productModel->getById($id);

        if (!$producto) {
            http_response_code(404);

            echo json_encode([
                'error' => 'Producto no encontrado'
            ]);

            exit;
        }

        try {
            $this->productModel->update(
                $id,
                $nombre,
                $descripcion,
                $precio
            );

            http_response_code(200);

            echo json_encode([
                'message' => 'Producto actualizado correctamente'
            ]);

            exit;

        } catch (PDOException $e) {
            http_response_code(500);

            echo json_encode([
                'error' => 'No se pudo actualizar el producto'
            ]);

            exit;
        }
    }

    public function destroy($id)
    {
        $producto = $this->productModel->getById($id);

        if (!$producto) {
            http_response_code(404);

            echo json_encode([
                'error' => 'Producto no encontrado'
            ]);

            exit;
        }

        try {
            $this->productModel->delete($id);

            http_response_code(200);

            echo json_encode([
                'message' => 'Producto eliminado correctamente'
            ]);

            exit;

        } catch (PDOException $e) {
            http_response_code(500);

            echo json_encode([
                'error' => 'No se pudo eliminar el producto'
            ]);

            exit;
        }
    }
}