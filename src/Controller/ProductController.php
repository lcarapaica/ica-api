<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;



class ProductController extends AbstractController
{
    /**
     * @Route("/api/products", name="get_products", methods={"GET"})
     */
    public function index(Request $request, ProductRepository $repository): JsonResponse
    {
        $search = $request->query->get('search', null);
        $limit = $request->query->getInt('limit', 25);
        $page = $request->query->getInt('page', 1);

        if (!in_array($limit, [25, 50, 100])) {
            $limit = 25;
        }
        $result = $repository->searchAndPaginate($search, $page, $limit);
        return $this->json($result);
    }

    //Creates a Product
    /** 
     * @Route("/api/products", name="create_product", methods={"POST"})
     */
    public function create(Request $request, ProductRepository $repository, ValidatorInterface $validator): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? []; //Obtains then decodes te request into a php associative array
        $product = new Product(); //Creates a new product instance to save the array into

        //Cycles through each variable, saving its value into the product instance
        $product->setName($data['name'] ?? '')
            ->setCategory($data['category'] ?? '')
            ->setBrand($data['brand'] ?? '')
            ->setModel($data['model'] ?? '')
            ->setCaracteristics($data['caracteristics'] ?? '')
            ->setColor($data['color'] ?? null)
            ->setSerial($data['serial'] ?? null)
            ->setQuality($data['quality'] ?? null)
            ->setLocation($data['location'] ?? null)
            ->setInStock($data['in_stock'] ?? '');

        $errors = $validator->validate($product); //Error checker
        if (count($errors) > 0) {
            return $this->json(['error' => (string) $errors], 400);
        }

        $repository->add($product, true); //Saves the product and updates the database

        return $this->json(['message' => 'Product created successfully', 'id' => $product->getId()], 201); //Success message
    }
}
