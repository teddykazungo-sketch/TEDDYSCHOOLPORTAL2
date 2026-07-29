<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Architecture | Unit 1</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>Web Technology Architecture</h1>
        <p>Understanding the Server-Side Stack</p>
    </header>

    <nav>
        <a href="index.php">Home Profile</a>
        <a href="about.php">Web Architecture & Concepts</a>
    </nav>

    <main>
        <h2>Core Component Roles</h2>

        <div class="architecture-card">
            <h3>1. Web Browser (Client)</h3>
            <p>The client application (e.g., Chrome, Firefox) that sends HTTP requests to the web server and renders the returned HTML, CSS, and JavaScript for the user[cite: 1].</p>
        </div>

        <div class="architecture-card">
            <h3>2. Apache (Web Server)</h3>
            <p>Listens for HTTP requests from the browser[cite: 1]. When a request for a <code>.php</code> file arrives, Apache routes it to the PHP runtime environment for execution rather than returning raw code[cite: 1].</p>
        </div>

        <div class="architecture-card">
            <h3>3. PHP Runtime & Zend Engine</h3>
            <p>A server-side scripting runtime[cite: 1]. The Zend Engine compiles PHP source code into opcodes and executes them dynamically to output pure HTML back to Apache[cite: 1].</p>
        </div>

        <div class="architecture-card">
            <h3>4. MySQL (Database Management System)</h3>
            <p>A relational database server used to securely store, retrieve, update, and delete application data required by dynamic web scripts[cite: 1].</p>
        </div>
    </main>

    <footer>
        <p>Generated dynamically via PHP on <?php echo date("d-m-Y H:i:s"); ?></p>
    </footer>

</body>
</html>