const http = require('http');
const fs = require('fs');

const server = http.createServer((req, res) => {
    
    if (req.url === '/') {
        fs.readFile('index.html', 'utf8', (err, data) => {
            if (err) {
                res.writeHead(500, { 'Content-Type': 'text/plain; charset=utf-8' });
                res.end('Помилка сервера: файл не знайдено');
            } else {
                res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
                res.end(data);
            }
        });
    } else if (req.url === '/api/time') {
        res.writeHead(200, { 'Content-Type': 'application/json; charset=utf-8' });
        res.end(JSON.stringify({ 
            message: 'Поточний час на сервері',
            time: new Date().toLocaleTimeString() 
        }));
    } else {
        res.writeHead(404, { 'Content-Type': 'text/plain; charset=utf-8' });
        res.end('Помилка 404: Такої сторінки не існує');
    }
});

const PORT = 8080;
server.listen(PORT, () => {
    console.log(`Сервер успішно запущено. Відкрийте http://localhost:${PORT}`);
});