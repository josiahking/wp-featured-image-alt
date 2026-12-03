# Featured Image Alt Text

A WordPress plugin for setting custom alternative text for the featured image of each post. It addresses the need for context-specific image descriptions when the same image is reused in different posts.

> **Repository status:** Original plugin source import is pending. This repository currently contains documentation only and is not yet an installable plugin.

## Why per-post alt text?

WordPress stores an image's default alternative text on its Media Library attachment. That default may not be appropriate in every post where the image appears. A post-specific override allows the description to match the surrounding content, without requiring separate image uploads for different contexts.

For example, the same photograph of a person at a desk might need a different description in an article about remote work than in an article about ergonomic workspaces.

## Intended use

- Set featured image alt text individually for each post.
- Write meaningful descriptions based on the context of the post.
- Support accessibility and descriptive image metadata without keyword stuffing.

Decorative images should have empty alternative text when appropriate. Meaningful images should have concise descriptions of their relevant content or function.

## Installation and usage

After the original plugin source is imported, install its ZIP using **Plugins → Add New → Upload Plugin** in WordPress and activate it. Detailed instructions for setting a post-specific value, fallback behaviour, supported post types and compatibility will be documented after inspecting the actual implementation.

## Validation and compatibility

The source has not yet been inspected or tested in this repository. WordPress and PHP version requirements, security checks and runtime behaviour remain to be verified.

## Maintainer

[Josiah Chinedu Gerald](https://github.com/josiahking)

## License

To be confirmed from the original plugin source.
