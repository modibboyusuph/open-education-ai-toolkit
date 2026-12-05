# Textbook-to-AI Question Generation Workflow

## Introduction

Artificial Intelligence can help educators create examination questions from textbooks, lecture notes, and other educational materials.

However, generating useful questions requires more than sending a document to an AI model.

A reliable system needs to extract content, understand its context, generate questions, validate the results, and allow human review.

This guide explains the complete workflow.

## 1. Document Upload

The process begins when a teacher or administrator uploads an educational document.

Supported formats may include:

- PDF
- DOCX
- TXT
- Scanned PDF
- Images of textbook pages

The application should validate file types, file sizes, and user permissions before accepting uploads.

## 2. Document Processing

After upload, the application extracts the document's content.

For text-based PDFs, a PDF extraction tool can retrieve the text directly.

For scanned PDFs and images, OCR is required.

The extracted content should preserve useful information such as:

- Document title
- Chapter
- Section
- Page number
- Extracted text

This metadata helps the system trace generated questions back to their sources.

## 3. Content Cleaning and Organization

Extracted text may contain formatting problems, repeated headers, broken paragraphs, and other unwanted content.

The application should clean and organize the text before sending it for further processing.

It should also identify chapters, headings, and meaningful sections where possible.

## 4. Text Chunking

Large textbooks should be divided into smaller sections called chunks.

Chunking makes it easier to retrieve relevant content and work within an AI model's context limits.

A good chunking strategy should:

- Preserve paragraph context.
- Respect chapter and section boundaries.
- Retain page references.
- Avoid unnecessary duplication.
- Keep related information together.

## 5. Content Retrieval

When a teacher requests questions from a particular topic, the system retrieves relevant textbook sections.

This can be done using keyword search, semantic search, or a combination of both.

Semantic search uses embeddings to find passages with related meanings.

The retrieved passages become the source material for question generation.

## 6. AI Question Generation

The retrieved content is provided to an AI model with clear instructions.

For example, the application may request:

- A specified number of questions.
- Four answer options per question.
- Exactly one correct answer.
- Three plausible incorrect options.
- An explanation for the correct answer.
- A reference to the source page.

The AI should be instructed not to introduce unsupported facts.

### Example output

**Question:** What is photosynthesis?

A. The process by which plants manufacture food using light energy.

B. The process by which animals digest food.

C. The movement of water through soil.

D. The process by which plants absorb minerals from rocks.

**Correct answer:** A

**Explanation:** Photosynthesis is the process through which green plants use light energy to manufacture food.

**Source:** Chapter 3, page 42.

This is an illustrative example, not a verified question from a particular textbook.

## 7. Structured Output

Generated questions should be returned in a predictable format.

For example, a JSON representation could look like this:

```json
{
  "question": "What is photosynthesis?",
  "options": [
    {
      "label": "A",
      "text": "The process by which plants manufacture food",
      "is_correct": true
    },
    {
      "label": "B",
      "text": "The process by which animals digest food",
      "is_correct": false
    },
    {
      "label": "C",
      "text": "The movement of water through soil",
      "is_correct": false
    },
    {
      "label": "D",
      "text": "The absorption of minerals from rocks",
      "is_correct": false
    }
  ],
  "explanation": "Plants use light energy to manufacture food.",
  "source_page": 42
}
```

Structured output makes it easier for an application to validate and store generated questions.

## 8. Question Validation

AI-generated questions should be validated before they are added to an examination database.

Useful validation rules include:

1. Every question must contain exactly four options.
2. Exactly one option must be marked correct.
3. Every option must contain valid text.
4. The question must relate to the requested topic.
5. The explanation should support the correct answer.
6. The source reference must be valid.
7. Duplicate questions should be detected where possible.

Passing these checks does not prove that a question is factually correct.

## 9. Human Review and Approval

A teacher or authorized reviewer should inspect generated questions before publication.

The reviewer should be able to:

- Edit question wording.
- Correct answer options.
- Change the correct answer.
- Update explanations.
- Verify source references.
- Reject unsuitable questions.
- Approve questions for use.

Human review is particularly important when questions will be used for formal examinations.

## 10. Saving Questions

After approval, questions can be saved in the application's question bank.

A useful question record may include:

- Question text
- Subject
- Topic
- Difficulty level
- Answer options
- Correct answer
- Explanation
- Source document
- Source page
- Reviewer
- Approval status

The database structure will depend on the application.

## 11. Complete Workflow

The overall process can be summarized as follows:

```text
Upload textbook
      |
      v
Extract text or perform OCR
      |
      v
Clean and organize content
      |
      v
Divide content into chunks
      |
      v
Retrieve relevant passages
      |
      v
Generate questions using AI
      |
      v
Validate question structure
      |
      v
Teacher reviews questions
      |
      v
Approve and save questions
```

## 12. Security and Reliability

A production system should also:

- Enforce document access permissions.
- Isolate each school's data.
- Protect uploaded documents.
- Validate AI-generated output.
- Record generation and review activities.
- Control AI usage and processing costs.
- Prevent unapproved questions from entering live examinations.

## Conclusion

Textbook-to-AI question generation combines document processing, OCR, embeddings, retrieval, and language models into one workflow.

The most important principle is that AI should assist educators rather than replace their judgment.

Generated questions should be traceable to their source materials, validated, and reviewed before they are used in examinations.
