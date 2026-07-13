<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\TaqyimatController;
use App\Repository\TaqyimatRepository;
use App\Entity\Taqyimat;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestTaqyimat extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(TaqyimatRepository::class);
        $this->controller = new TaqyimatController($this->repository);
    }

    public function testGetTaqyimat()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([new Taqyimat()]);

        $response = $this->controller->getTaqyimat();
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostTaqyimat()
    {
        $request = $this->createMock(Request::class);
        $request->expects($this->once())
            ->method('request')
            ->with('json')
            ->willReturn(['name' => 'Test Taqyimat']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock('PDOStatement'));

        $response = $this->controller->postTaqyimat($request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutTaqyimat()
    {
        $request = $this->createMock(Request::class);
        $request->expects($this->once())
            ->method('request')
            ->with('json')
            ->willReturn(['name' => 'Updated Taqyimat']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock('PDOStatement'));

        $response = $this->controller->putTaqyimat(1, $request);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteTaqyimat()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock('PDOStatement'));

        $response = $this->controller->deleteTaqyimat(1);
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}



// App\Controller\TaqyimatController.php

namespace App\Controller;

use App\Repository\TaqyimatRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TaqyimatController
{
    private $repository;

    public function __construct(TaqyimatRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getTaqyimat()
    {
        return new Response(json_encode($this->repository->findAll()), 200);
    }

    public function postTaqyimat(Request $request)
    {
        $data = json_decode($request->request->get('json'), true);
        // Save data to database using PDO
        $this->pdo->prepare('INSERT INTO taqyimat (name) VALUES (:name)');
        $this->pdo->bindParam(':name', $data['name']);
        $this->pdo->execute();
        return new Response('', 201);
    }

    public function putTaqyimat($id, Request $request)
    {
        $data = json_decode($request->request->get('json'), true);
        // Update data in database using PDO
        $this->pdo->prepare('UPDATE taqyimat SET name = :name WHERE id = :id');
        $this->pdo->bindParam(':name', $data['name']);
        $this->pdo->bindParam(':id', $id);
        $this->pdo->execute();
        return new Response('', 200);
    }

    public function deleteTaqyimat($id)
    {
        // Delete data from database using PDO
        $this->pdo->prepare('DELETE FROM taqyimat WHERE id = :id');
        $this->pdo->bindParam(':id', $id);
        $this->pdo->execute();
        return new Response('', 204);
    }
}