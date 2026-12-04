# Upstream OpenAPI change: 2026-12-04

The [vendor-published OpenAPI](https://docs.api.casafari.com/openapi.json) still reports version 0.1.0, but its SHA-256 is now 676ba8d0a324673c0f09d9ef95e43f030685eec62b8f3e00c965087a13608196. The operation count remains 46. The earlier contract and SDK are unchanged in this draft.

## What changes

- Breaking: comparables_types[] for new development comparables replaces the previous enum values with apartment_development and house_development.
- Floor enums gain basement.
- Two webhook secret rotation operations no longer declare their request body as required.

## Reproduction and publication

In a disposable checkout, with PHP 8.4 and Composer, fetch the exact vendor document and check its hash. Compare and test the existing generated code with composer regenerate:check; then replace the local input and run composer regenerate, composer regenerate:check and composer test. The internal candidate reproduced 929 source files from the old contract, generated 930 from the new one, and passed 14 tests with 82 assertions without contacting API operations.

Do not apply a generated-only patch to the public tree while leaving the old input in place: the drift check must continue to protect the release. Per NOTICE.md, first verify permission to redistribute the new contract, or agree on a design that generates from a digest-pinned externally stored input. Separately decide how to communicate or handle the breaking enum change before release. This draft contains neither the updated OpenAPI file nor its generated sources; VERSION is unchanged.
