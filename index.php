<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PHP Chat App</title>
<style>
  * { box-sizing: border-box; }
  body { margin: 0; background: #dfe7e4; color: #17302b; font: 16px/1.5 system-ui, sans-serif; }
  main { max-width: 560px; height: 100dvh; margin: auto; display: flex; flex-direction: column; background: #fff; }
  header { padding: 12px 16px; background: #14594a; color: #fff; }
  h1 { margin: 0; font-size: 1.2rem; }
  #status { font-size: .85rem; }
  #messages { flex: 1; overflow-y: auto; padding: 16px; }
  .msg { width: fit-content; max-width: 80%; margin-bottom: 10px; padding: 8px 12px; border-radius: 12px; background: #eef2f1; overflow-wrap: anywhere; white-space: pre-wrap; }
  .mine { margin-left: auto; background: #cdeadf; }
  .meta { font-size: .75rem; color: #4d6660; }
  form { display: flex; flex-wrap: wrap; gap: 8px; padding: 12px; border-top: 1px solid #ccd8d4; }
  input, button { font: inherit; padding: 8px 12px; border: 1px solid #9bb0aa; border-radius: 8px; }
  #name { width: 100%; }
  #message { flex: 1; min-width: 0; }
  button { background: #14594a; color: #fff; cursor: pointer; }
</style>
</head>
<body>
<main>
  <header><h1>PHP Chat App</h1><div id="status">Connecting…</div></header>
  <div id="messages"></div>
  <form id="form">
    <input id="name" name="name" placeholder="Your name" maxlength="30" required>
    <input id="message" name="message" placeholder="Type a message" maxlength="500" required autocomplete="off">
    <button>Send</button>
  </form>
</main>
<script>
const $ = id => document.getElementById(id);
let lastId = 0;

function show(m) {
  if (m.id <= lastId) return; // already on screen
  lastId = m.id;
  const box = $('messages');
  const atBottom = box.scrollHeight - box.scrollTop - box.clientHeight < 60;

  const div = document.createElement('div');
  div.className = 'msg' + (m.name === $('name').value.trim() ? ' mine' : '');
  const meta = document.createElement('div');
  meta.className = 'meta';
  meta.textContent = m.name + ', ' + new Date(m.time * 1000).toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'});
  div.append(meta, m.text); // inserted as text, so HTML is never run
  box.append(div);

  if (atBottom) box.scrollTop = box.scrollHeight;
}

// AJAX polling: ask for new messages, wait 1.5s, repeat
async function poll() {
  try {
    const res = await fetch('api.php?after=' + lastId);
    if (!res.ok) throw new Error();
    (await res.json()).forEach(show);
    $('status').textContent = 'Connected';
  } catch {
    $('status').textContent = 'Connection lost. Retrying…';
  }
  setTimeout(poll, 1500);
}

$('form').addEventListener('submit', async e => {
  e.preventDefault();
  try {
    const res = await fetch('api.php', {
      method: 'POST',
      headers: {'X-Requested-With': 'fetch'},
      body: new FormData(e.target)
    });
    const data = await res.json();
    if (!res.ok) return alert(data.error);
    $('message').value = '';
    $('message').focus();
  } catch {
    alert('Message not sent. Check your connection and try again.');
  }
});

poll();
</script>
</body>
</html>
