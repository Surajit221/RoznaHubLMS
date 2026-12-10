<!DOCTYPE html>
<html>
<head>
    <title>Admin - Generate Reader</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-4">Generate AI Reader</h2>

    <input id="title" placeholder="Reader Title"
        class="w-full p-2 border mb-3 rounded">

    <select id="level" class="w-full p-2 border mb-3 rounded">
        <option value="A1">A1</option>
        <option value="A2">A2</option>
        <option value="B1">B1</option>
    </select>

    <button onclick="generateReader()"
        class="bg-[#008080] text-white px-4 py-2 rounded w-full">
        Generate Reader
    </button>

    <div id="status" class="mt-4 text-sm text-gray-600"></div>

</div>

<script>

function generateReader() {

    let title = document.getElementById('title').value;
    let level = document.getElementById('level').value;

    document.getElementById('status').innerText = "Generating... ⏳";

    fetch('/api/reader/generate-full', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ title, level })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('status').innerText = "✅ Reader Created!";
        window.location = '/reader/'+data.id;
    });

}
</script>

</body>
</html>