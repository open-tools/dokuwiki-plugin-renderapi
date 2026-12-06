# Render API plugin for DokuWiki

Adds one remote API call, `plugin.renderapi.render`, which renders wiki
text that has **not** been saved. Editors use it for an exact live
preview, including all syntax plugins installed in the wiki. It was written
for the [DokuWiki extension for VS Code](https://github.com/open-tools/vscode-dokuwiki).

```
plugin.renderapi.render(string text, string page): string
```

- `page` is the page the text belongs to; relative links and media are
  resolved against it.
- By default the call needs **edit** permission on `page`, because it works
  like an edit preview (see the setting `minperm` below). Unlike DokuWiki's
  own preview it does not save a draft or lock the page.
- The returned XHTML keeps DokuWiki's section edit markers
  (`<!-- EDIT{…} -->`), whose byte ranges let clients map the output back
  to the source text.

## Requirements

- DokuWiki 2024-02-06 "Kaos" or later (JSON-RPC API and token authentication).
- The remote API must be enabled (`remote` and `remoteuser` settings), and the
  user needs an API token (user profile → "Authentication Tokens").

## Settings

| Setting | Default | Description |
| --- | --- | --- |
| `minperm` | `edit` | Permission on the page needed to render text: `edit` or `read`. |

With `read`, users with read-only access can use live previews as well.
They still see only content they may read: syntax that pulls in other pages
checks their permissions as usual. But they can make the server render any
text, and syntax plugins that store data while rendering (rather than when a
page is saved) may run for them. Without read permission on the page the call
is always refused.

## Example

```sh
curl -s https://wiki.example.org/lib/exe/jsonrpc.php \
  -H "Authorization: Bearer $TOKEN" -H 'Content-Type: application/json' \
  -d '{"jsonrpc":"2.0","id":1,"method":"plugin.renderapi.render","params":{"text":"**Hello**","page":"playground:playground"}}'
```

## License

GPL 2 or later, see [LICENSE](LICENSE).
