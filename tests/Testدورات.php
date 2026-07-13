<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\دوراتController;
use App\Repository\دوراتRepository;
use App\Entity\دورة;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityNotFoundException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;

class Testدورات extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(دوراتRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->controller = new دوراتController($this->repository, $this->entityManager);
    }

    public function testGetAll(): void
    {
        $expectedResponse = [
            new دورة(),
            new دورة(),
        ];

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn($expectedResponse);

        $response = $this->controller->getAll();

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testGetById(): void
    {
        $id = 1;
        $expectedResponse = new دورة();

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn($expectedResponse);

        $response = $this->controller->getById($id);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testGetByIdNotFound(): void
    {
        $id = 1;

        $this->repository->expects($this->once())
            ->method('find')
            ->with($id)
            ->willReturn(null);

        $this->expectException(NotFoundHttpException::class);

        $this->controller->getById($id);
    }

    public function testCreate(): void
    {
        $data = [
            'name' => 'دورة جديدة',
            'description' => 'وصف جديد',
        ];

        $expectedResponse = new دورة();

        $this->repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($expectedResponse);

        $response = $this->controller->create($data);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testUpdate(): void
    {
        $id = 1;
        $data = [
            'name' => 'دورة مُحديثة',
            'description' => 'وصف مُحدث',
        ];

        $expectedResponse = new دورة();

        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn($expectedResponse);

        $response = $this->controller->update($id, $data);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, json_decode($response->getContent(), true));
    }

    public function testUpdateNotFound(): void
    {
        $id = 1;
        $data = [
            'name' => 'دورة مُحديثة',
            'description' => 'وصف مُحدث',
        ];

        $this->repository->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willThrowException(new EntityNotFoundException());

        $this->expectException(NotFoundHttpException::class);

        $this->controller->update($id, $data);
    }

    public function testDelete(): void
    {
        $id = 1;

        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id);

        $response = $this->controller->delete($id);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteNotFound(): void
    {
        $id = 1;

        $this->repository->expects($this->once())
            ->method('delete')
            ->with($id)
            ->willThrowException(new EntityNotFoundException());

        $this->expectException(NotFoundHttpException::class);

        $this->controller->delete($id);
    }
}



// App\Controller\دوراتController.php

namespace App\Controller;

use App\Repository\دوراتRepository;
use App\Entity\دورة;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class دوراتController
{
    private $repository;
    private $entityManager;

    public function __construct(دوراتRepository $repository, EntityManagerInterface $entityManager)
    {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    public function getAll(): Response
    {
        $dorats = $this->repository->findAll();

        return new Response(json_encode($dorats));
    }

    public function getById(int $id): Response
    {
        $dorat = $this->repository->find($id);

        if (!$dorat) {
            throw new NotFoundHttpException('دورة غير موجودة');
        }

        return new Response(json_encode($dorat));
    }

    public function create(array $data): Response
    {
        $dorat = new دورة();
        $dorat->setName($data['name']);
        $dorat->setDescription($data['description']);

        $this->repository->create($dorat);

        return new Response('', Response::HTTP_CREATED);
    }

    public function update(int $id, array $data): Response
    {
        $dorat = $this->repository->find($id);

        if (!$dorat) {
            throw new NotFoundHttpException('دورة غير موجودة');
        }

        $dorat->setName($data['name']);
        $dorat->setDescription($data['description']);

        $this->repository->update($id, $dorat);

        return new Response('', Response::HTTP_OK);
    }

    public function delete(int $id): Response
    {
        $this->repository->delete($id);

        return new Response('', Response::HTTP_NO_CONTENT);
    }
}