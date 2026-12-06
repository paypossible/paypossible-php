# Implementation plan: shared error responses → 0.2.0

## Stage 0: Commit the spec update
**Goal**: New spec committed; conformance tests follow response `$ref`s.
**Success Criteria**: `composer ci` green; conformance tests cover every error example in the spec.
**Tests**: Existing conformance suite.
**Status**: Complete

## Stage 1: Rename FieldErrors → ValidationErrors
**Goal**: The field-error tree is named as in the spec.
**Success Criteria**: No `FieldErrors` left in src/tests/docs; `composer ci` green.
**Tests**: ValidationErrorsTest, incl. a nested ValidationErrors inside a list item's field.
**Status**: Not Started

## Stage 2: ErrorMapper::exceptionClass
**Goal**: One mapping from status and code to exception class.
**Success Criteria**: fromResponse uses it; behaviour unchanged.
**Tests**: ErrorMapperTest case per status/code pair.
**Status**: Not Started

## Stage 3: Generator resolves $refs, writes typed @throws
**Goal**: Each resource method documents the exceptions its spec responses can raise.
**Success Criteria**: Unknown $ref or error code stops generation; regenerated src/ committed.
**Tests**: Spec unit tests on in-memory documents; @throws of Leads::ping and Loans::createOrder.
**Status**: Not Started

## Stage 4: Spec-driven error tests
**Goal**: Shared examples tested once; every operation error response checked against ErrorCode.
**Success Criteria**: No duplicated cases; ErrorResponsesTest covers every operation error response.
**Tests**: ErrorExamplesTest, ErrorResponsesTest.
**Status**: Not Started

## Stage 5: Docs and release 0.2.0
**Goal**: README, CONTRIBUTING, CHANGELOG, Version updated; local tag v0.2.0.
**Success Criteria**: ReadmeTest green; `composer ci` green.
**Tests**: ReadmeTest, VersionTest.
**Status**: Not Started
