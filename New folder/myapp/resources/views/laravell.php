<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Django vs Laravel Cheat Sheet</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
      color: #000;
    }
    h1, h2 {
      text-align: center;
    }
    .print-btn {
      display: block;
      margin: 20px auto;
      padding: 10px 20px;
      font-size: 16px;
      border: 1px solid #000;
      background: #f9f9f9;
      cursor: pointer;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 40px;
    }
    th, td {
      border: 1px solid #000;
      padding: 10px;
      vertical-align: top;
    }
    th {
      background-color: #f0f0f0;
    }
    pre {
      background: #f8f8f8;
      border: 1px solid #ccc;
      padding: 10px;
      overflow-x: auto;
      font-family: "Courier New", monospace;
    }
    @media print {
      .print-btn { display: none; }
      body { margin: 20mm; }
      pre { page-break-inside: avoid; }
    }
  </style>
</head>
<body>
  <h1>Django vs Laravel Cheat Sheet</h1>
  <button class="print-btn" onclick="window.print()">🖨️ Download / Print as PDF</button>

  <h2>1. Basic Syntax</h2>
  <table>
    <tr><th>Concept</th><th>Django</th><th>Laravel</th></tr>
    <tr>
      <td>Variable</td>
      <td>{{ "{{ user.name }}" }}</td>
      <td>{{ "{{ $user->name }}" }}</td>
    </tr>
    <tr>
      <td>Loop</td>
      <td>{% for user in users %}<br>  {{ "{{ user.name }}" }}<br>{% endfor %}</td>
      <td>@foreach($users as $user)<br>  {{ "{{ $user->name }}" }}<br>@endforeach</td>
    </tr>
    <tr>
      <td>Condition</td>
      <td>{% if user.is_active %} Active {% else %} Inactive {% endif %}</td>
      <td>@if($user->active) Active @else Inactive @endif</td>
    </tr>
  </table>

  <h2>2. Routing</h2>
  <table>
    <tr><th>Django</th><th>Laravel</th></tr>
    <tr>
      <td><pre># urls.py
from django.urls import path
from . import views

urlpatterns = [
  path('home/', views.home, name='home')
]</pre></td>
      <td><pre>// web.php
Route::get('/home', [HomeController::class, 'index'])->name('home');</pre></td>
    </tr>
  </table>

  <h2>3. Controllers / Views</h2>
  <table>
    <tr><th>Django</th><th>Laravel</th></tr>
    <tr>
      <td><pre># views.py
def home(request):
    users = User.objects.all()  # Fetch all users
    return render(request, 'home.html', {'users': users})</pre></td>
      <td><pre>// HomeController.php
public function index() {
    $users = User::all(); // Fetch all users
    return view('home', compact('users'));
}</pre></td>
    </tr>
  </table>

  <h2>4. Models & ORM</h2>
  <table>
    <tr><th>Django</th><th>Laravel</th></tr>
    <tr>
      <td><pre># models.py
from django.db import models
class User(models.Model):
    name = models.CharField(max_length=100)
    email = models.EmailField(unique=True)</pre></td>
      <td><pre>// User.php
class User extends Model {
    protected $fillable = ['name', 'email'];
}</pre></td>
    </tr>
    <tr>
      <td><pre># Query Example
users = User.objects.filter(is_active=True)</pre></td>
      <td><pre>// Query Example
$users = User::where('active', true)->get();</pre></td>
    </tr>
  </table>

  <h2>5. Templates / Blade</h2>
  <table>
    <tr><th>Django</th><th>Laravel</th></tr>
    <tr>
      <td><pre>{% extends 'base.html' %}
{% block content %}
<h1>{{ "{{ title }}" }}</h1>
{% include 'partials/footer.html' %}
{% endblock %}</pre></td>
      <td><pre>@extends('layouts.app')
@section('content')
<h1>{{ "{{ $title }}" }}</h1>
@include('partials.footer')
@endsection</pre></td>
    </tr>
  </table>

  <h2>6. Forms</h2>
  <table>
    <tr><th>Django</th><th>Laravel</th></tr>
    <tr>
      <td><pre># forms.py
from django import forms
class UserForm(forms.ModelForm):
    class Meta:
        model = User
        fields = ['name', 'email']</pre></td>
      <td><pre>// Controller
public function store(Request $request) {
    User::create($request->only(['name','email']));
}</pre></td>
    </tr>
  </table>

  <h2>7. Middleware</h2>
  <table>
    <tr><th>Django</th><th>Laravel</th></tr>
    <tr>
      <td><pre># middleware.py
class SimpleMiddleware:
    def __call__(self, request):
        response = self.get_response(request)
        return response</pre></td>
      <td><pre>// ExampleMiddleware.php
public function handle($request, Closure $next) {
    return $next($request);
}</pre></td>
    </tr>
  </table>

  <h2>8. Authentication</h2>
  <table>
    <tr><th>Django</th><th>Laravel</th></tr>
    <tr>
      <td><pre># views.py
from django.contrib.auth import authenticate, login
user = authenticate(request, username='john', password='secret')
if user:
    login(request, user)</pre></td>
      <td><pre>// LoginController.php
if (Auth::attempt(['email' => $email, 'password' => $password])) {
    return redirect()->intended('dashboard');
}</pre></td>
    </tr>
  </table>

  <h2>9. Example HTML Snippets</h2>
  <pre>
<!-- Django Template Example -->
{% for user in users %}
  <p>{{ "{{ user.name }}" }}</p>
{% endfor %}

<!-- Laravel Blade Example -->
@foreach($users as $user)
  <p>{{ "{{ $user->name }}" }}</p>
@endforeach

<!-- Form Example -->
<form method="POST" action="/submit">
  <input type="text" name="name" placeholder="Enter name">
  <input type="email" name="email" placeholder="Enter email">
  <button type="submit">Submit</button>
</form>
  </pre>
</body>
</html>