# Workflows

`actions.lock` lists the commit each action runs at. GitHub refuses an action that is missing from it, so after adding a workflow or changing a `uses:` line, run this from the root of the repository and commit the result:

```shell
gh extension install github/gh-actions-lock
gh actions-lock
```

The file is generated, please don't edit it by hand. [More about the lockfile](https://docs.github.com/en/actions/how-tos/secure-your-work/lock-workflow-dependencies).
