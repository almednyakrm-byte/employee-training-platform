<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\EmployeeController;
use App\Repository\EmployeeRepository;
use App\Service\EmployeeService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class Testموظفين extends TestCase
{
    private $employeeController;
    private $employeeRepository;
    private $employeeService;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->employeeRepository = $this->createMock(EmployeeRepository::class);
        $this->employeeService = $this->createMock(EmployeeService::class);
        $this->employeeController = new EmployeeController($this->employeeService);
    }

    public function testGetEmployees()
    {
        $expectedEmployees = ['employee1', 'employee2'];
        $this->employeeRepository->expects($this->once())
            ->method('getAllEmployees')
            ->willReturn($expectedEmployees);
        $response = $this->employeeController->getEmployees();
        $this->assertEquals($expectedEmployees, $response);
    }

    public function testCreateEmployee()
    {
        $employeeData = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $this->employeeService->expects($this->once())
            ->method('createEmployee')
            ->with($employeeData)
            ->willReturn(['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com']);
        $response = $this->employeeController->createEmployee($employeeData);
        $this->assertEquals(['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'], $response);
    }

    public function testUpdateEmployee()
    {
        $employeeId = 1;
        $employeeData = ['name' => 'Jane Doe', 'email' => 'jane@example.com'];
        $this->employeeService->expects($this->once())
            ->method('updateEmployee')
            ->with($employeeId, $employeeData)
            ->willReturn(['id' => 1, 'name' => 'Jane Doe', 'email' => 'jane@example.com']);
        $response = $this->employeeController->updateEmployee($employeeId, $employeeData);
        $this->assertEquals(['id' => 1, 'name' => 'Jane Doe', 'email' => 'jane@example.com'], $response);
    }

    public function testDeleteEmployee()
    {
        $employeeId = 1;
        $this->employeeService->expects($this->once())
            ->method('deleteEmployee')
            ->with($employeeId)
            ->willReturn(true);
        $response = $this->employeeController->deleteEmployee($employeeId);
        $this->assertTrue($response);
    }
}



// EmployeeController.php

namespace App\Controller;

use App\Service\EmployeeService;

class EmployeeController
{
    private $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function getEmployees()
    {
        return $this->employeeService->getAllEmployees();
    }

    public function createEmployee(array $employeeData)
    {
        return $this->employeeService->createEmployee($employeeData);
    }

    public function updateEmployee(int $employeeId, array $employeeData)
    {
        return $this->employeeService->updateEmployee($employeeId, $employeeData);
    }

    public function deleteEmployee(int $employeeId)
    {
        return $this->employeeService->deleteEmployee($employeeId);
    }
}



// EmployeeService.php

namespace App\Service;

class EmployeeService
{
    public function getAllEmployees()
    {
        // Mocked method, should be implemented using PDO
        return [];
    }

    public function createEmployee(array $employeeData)
    {
        // Mocked method, should be implemented using PDO
        return [];
    }

    public function updateEmployee(int $employeeId, array $employeeData)
    {
        // Mocked method, should be implemented using PDO
        return [];
    }

    public function deleteEmployee(int $employeeId)
    {
        // Mocked method, should be implemented using PDO
        return true;
    }
}



// EmployeeRepository.php

namespace App\Repository;

class EmployeeRepository
{
    public function getAllEmployees()
    {
        // Mocked method, should be implemented using PDO
        return [];
    }
}