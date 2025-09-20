<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brunei License Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            position: relative;
            min-height: 100vh;
        }
        
        /* Brunei-inspired pattern overlay */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(0, 91, 187, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(0, 91, 187, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 25%);
            z-index: -1;
        }
        
        /* Content container with subtle white background */
        .container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: 1px solid #d1d5db;
        }
        
        /* Logo header */
        .logo-header {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            padding: 15px;
            background: linear-gradient(to right, #003B73, #00264d);
            color: white;
            border-radius: 8px;
            border-bottom: 5px solid #F4EA40;
        }
        
        .logo {
            width: 70px;
            height: 70px;
            margin-right: 15px;
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: bold;
        }
        
        .logo-subtext {
            font-size: 14px;
            opacity: 0.9;
        }
        
        table {
            border-collapse: collapse;
            width: 100%;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        input, select, button {
            margin: 2px;
            padding: 5px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .logout-button {
            background-color: #f44336;
            color: white;
            border: none;
            cursor: pointer;
            padding: 5px 10px;
        }
    </style>
</head>
<body>

    <!-- Logo Header -->
    <div class="logo-header">
        <!-- SVG Logo for Brunei License Management -->
        <svg class="logo" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
            <!-- Background -->
            <circle cx="50" cy="50" r="48" fill="#003B73" stroke="#F4EA40" stroke-width="2" />
            
            <!-- Inner circle -->
            <circle cx="50" cy="50" r="36" fill="#fff" />
            
            <!-- Brunei emblem inspired design -->
            <path d="M50 20 L60 40 L80 45 L65 60 L70 80 L50 70 L30 80 L35 60 L20 45 L40 40 Z" fill="#CF0921" />
            
            <!-- Document symbol -->
            <rect x="40" y="55" width="20" height="15" rx="2" fill="#003B73" />
            <line x1="45" y1="60" x2="55" y2="60" stroke="#F4EA40" stroke-width="1.5" />
            <line x1="45" y1="64" x2="55" y2="64" stroke="#F4EA40" stroke-width="1.5" />
            <line x1="45" y1="68" x2="55" y2="68" stroke="#F4EA40" stroke-width="1.5" />
            
            <!-- Stars -->
            <circle cx="35" cy="35" r="2" fill="#003B73" />
            <circle cx="50" cy="30" r="2" fill="#003B73" />
            <circle cx="65" cy="35" r="2" fill="#003B73" />
        </svg>
        
        <div>
            <div class="logo-text">Brunei License Management</div>
            
            <div class="logo-subtext">Government of Brunei Darussalam</div>
        </div>
    </div>

    <div class="container">
        <!-- User Info + Logout -->
        <div class="header">
            <div>
                @auth
                    <strong>Welcome, {{ Auth::user()->name }}</strong>
                @endauth
            </div>
            <div>
                @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-button">Logout</button>
                </form>
                @endauth
            </div>
        </div>

        <h1>Brunei License Management</h1>

        <!-- Add License Form -->
        <form action="{{ route('license.store') }}" method="POST" class="mb-4">
            @csrf
            <input type="text" name="nric" placeholder="NRIC" required>
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="license_type" placeholder="License Type" required>
            <input type="date" name="issue_date" required>
            <input type="date" name="expiry_date" required>
            <select name="status" required>
                <option value="active">Active</option>
                <option value="expired">Expired</option>
                <option value="suspended">Suspended</option>
            </select>
            <button type="submit">Add License</button>
        </form>

        <!-- License Table -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NRIC</th>
                    <th>Name</th>
                    <th>License Type</th>
                    <th>Issue Date</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($licenses as $license)
                <tr>
                    <td>{{ $license->id }}</td>
                    <td>{{ $license->nric }}</td>
                    <td>{{ $license->name }}</td>
                    <td>{{ $license->license_type }}</td>
                    <td>{{ $license->issue_date }}</td>
                    <td>{{ $license->expiry_date }}</td>
                    <td>{{ $license->status }}</td>
                    <td>
                        <!-- Edit Form -->
                        <form action="{{ route('license.update', $license->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <input type="text" name="nric" value="{{ $license->nric }}" required>
                            <input type="text" name="name" value="{{ $license->name }}" required>
                            <input type="text" name="license_type" value="{{ $license->license_type }}" required>
                            <input type="date" name="issue_date" value="{{ $license->issue_date }}" required>
                            <input type="date" name="expiry_date" value="{{ $license->expiry_date }}" required>
                            <select name="status" required>
                                <option value="active" @if($license->status=="active") selected @endif>Active</option>
                                <option value="expired" @if($license->status=="expired") selected @endif>Expired</option>
                                <option value="suspended" @if($license->status=="suspended") selected @endif>Suspended</option>
                            </select>
                            <button type="submit">Update</button>
                        </form>

                        <!-- Delete Form -->
                        <form action="{{ route('license.destroy', $license->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>