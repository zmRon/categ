<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Employees</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>



<div class="container">

  <h1>Employee</h1>



  <form action="/EmployeePost" method="POST" class="employee-form">

    @csrf



    <div class="form-group">

      <label for="EmployeeFirstname">FirstName:</label>

      <input type="text" id="FirstName" name="EmployeeFirstname">

    </div>



    <div class="form-group">

      <label for="EmployeeLastname">LastName:</label>

      <input type="text" id="LastName" name="EmployeeLastname">

    </div>

    <div class="form-group">
        <label for="EmployeeJob">Job:</label>
        <input type="text" id="Job" name="EmployeeJob">
    </div>

    <div class="form-group">
        <label for="Employeesalary">Salary:</label>
        <input type="text" id="salary" name="Employeesalary">
    </div>


    <button type="submit" class="btn-submit">Save</button>

  </form>



  <hr>



  <table class="employee-table">

    <thead>

      <tr>

        <th>ID</th>

        <th>FirstName</th>
        <th>LastName</th>
        <th>Job</th>
        <th>Salary</th>

      </tr>

    </thead>

    <tbody>

      @foreach($employee as $worker)

      <tr>

        <td>{{ $worker->id }}</td>

        <td>{{ $worker->firstname }}</td>

        <td>{{ $worker->lastname }}</td>

        <td>{{ $worker->job }}</td>

        <td>{{ $worker->salary }}</td>

      </tr>

      @endforeach

    </tbody>

  </table>

</div>



</body>

</html>