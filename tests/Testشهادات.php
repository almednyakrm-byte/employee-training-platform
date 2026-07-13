<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\شهاداتController;
use App\Repository\شهاداتRepository;
use App\Entity\شهادات;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;

class Testشهادات extends TestCase
{
    private $controller;
    private $repository;
    private $request;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock('PDO');
        $this->repository = $this->createMock(شهاداتRepository::class);
        $this->controller = new شهاداتController($this->repository);
        $this->request = new Request();
    }

    public function testGetAll()
    {
        $expectedResponse = new Response(json_encode([new شهادات()]));
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new شهادات()]);
        $response = $this->controller->getAll($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne()
    {
        $expectedResponse = new Response(json_encode(new شهادات()));
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(new شهادات());
        $this->request->attributes->set('id', 1);
        $response = $this->controller->getOne($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOneNotFound()
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);
        $this->request->attributes->set('id', 1);
        $this->controller->getOne($this->request);
    }

    public function testCreate()
    {
        $expectedResponse = new Response(json_encode(new شهادات()));
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO شهادات (field1, field2) VALUES (:field1, :field2)');
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['field1' => 'value1', 'field2' => 'value2']);
        $this->repository->expects($this->once())
            ->method('create')
            ->with(new شهادات('value1', 'value2'));
        $this->request->request->set('field1', 'value1');
        $this->request->request->set('field2', 'value2');
        $response = $this->controller->create($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $expectedResponse = new Response(json_encode(new شهادات()));
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE شهادات SET field1 = :field1, field2 = :field2 WHERE id = :id');
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['field1' => 'value1', 'field2' => 'value2', 'id' => 1]);
        $this->repository->expects($this->once())
            ->method('update')
            ->with(new شهادات('value1', 'value2'));
        $this->request->attributes->set('id', 1);
        $this->request->request->set('field1', 'value1');
        $this->request->request->set('field2', 'value2');
        $response = $this->controller->update($this->request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $expectedResponse = new Response();
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM شهادات WHERE id = :id');
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);
        $this->request->attributes->set('id', 1);
        $response = $this->controller->delete($this->request);
        $this->assertEquals($expectedResponse, $response);
    }
}


Note: This test file assumes that the `شهاداتController` class has methods for each CRUD operation, and that the `شهاداتRepository` class has methods for creating, updating, and deleting `شهادات` entities. The test file also assumes that the `شهادات` entity has fields `field1` and `field2`. You may need to modify the test file to match the actual implementation of your code.