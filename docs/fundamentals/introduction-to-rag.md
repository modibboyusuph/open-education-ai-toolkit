# Introduction to Retrieval-Augmented Generation (RAG)

## 1. Introduction

Large Language Models (LLMs) can generate useful responses, but they have limitations.

They may not know the contents of a particular textbook, school handbook, company document, or private knowledge base.

Retrieval-Augmented Generation (RAG) is an approach that combines information retrieval with language generation.

It allows an AI application to retrieve relevant information from an external knowledge source and provide that information to a language model as context when generating a response.

This makes RAG particularly useful for applications that need to answer questions using specific documents.

## 2. What Is RAG?

RAG stands for Retrieval-Augmented Generation.

It combines three main activities:

1. Retrieval: Finding relevant information from an external knowledge source.
2. Augmentation: Supplying the retrieved information as additional context.
3. Generation: Asking a language model to generate a response using the supplied context.

For example, imagine a student asking:

"What are the functions of the human respiratory system according to my biology textbook?"

A general language model might provide an answer from its learned knowledge.

A RAG-powered application can first search the student's selected textbook, retrieve relevant passages, and provide them to the language model.

The model can then generate an answer based on those passages.

## 3. How Does RAG Work?

A typical RAG application has two major processes:

- Document ingestion.
- Question answering.

### 3.1 Document Ingestion

Document ingestion prepares information so that it can be searched later.

The process commonly includes:

**Step 1: Document collection**

Collect the documents the application should use.

Examples include:

- PDF textbooks.
- Educational notes.
- Research papers.
- School policies.
- Study materials.

**Step 2: Text extraction**

Extract readable content from the documents.

For scanned PDFs, optical character recognition (OCR) may be necessary.

**Step 3: Text chunking**

Divide the extracted content into smaller sections called chunks.

Chunking makes it easier to retrieve relevant portions instead of supplying an entire document to the model.

**Step 4: Embedding generation**

Convert each text chunk into a numerical representation called an embedding.

Embeddings are designed to capture semantic relationships between pieces of information.

**Step 5: Storage**

Store the chunks, embeddings, and relevant metadata in a searchable storage system.

Metadata may include:

- Document identifier.
- Page number.
- Chapter.
- Subject.
- School or tenant identifier.

### 3.2 Question Answering

When a user submits a question, the application performs another process.

**Step 1: Receive the question**

The user asks a question about the available educational material.

**Step 2: Generate a query embedding**

Convert the question into an embedding using a compatible embedding model.

**Step 3: Retrieve relevant chunks**

Search the stored embeddings to identify content relevant to the question.

**Step 4: Build the context**

Prepare the retrieved passages and combine them with the user's question.

**Step 5: Generate the response**

Send the question and retrieved context to a language model.

**Step 6: Return the answer**

Present the generated response, ideally with references to the original documents.

## 4. Understanding Embeddings

An embedding is a numerical representation of information.

For example, the following sentences have related meanings:

- A teacher explains a lesson.
- An instructor teaches a class.

An embedding model may represent these sentences as vectors that are relatively close in a semantic vector space.

This makes semantic search possible.

Unlike ordinary keyword search, semantic search can identify related concepts even when they use different words.

However, embedding similarity does not guarantee that retrieved information is correct or relevant. Retrieval results still require appropriate evaluation.

## 5. Understanding Vector Databases

Vector databases are systems designed to store and search numerical vectors efficiently.

They are commonly used in RAG applications.

Examples include:

- PostgreSQL with pgvector.
- Qdrant.
- Milvus.
- Weaviate.
- Chroma.

Some relational databases and search engines also provide vector search capabilities.

A RAG application may store the original text, its embedding, and metadata together.

The appropriate storage technology depends on the application's scale, infrastructure, search requirements, and maintenance constraints.

## 6. Understanding Chunking

Chunking is the process of dividing large documents into smaller pieces.

Consider a textbook containing 300 pages.

Instead of sending the entire textbook to an LLM for every question, an application can divide it into smaller sections and retrieve only the relevant passages.

Common chunking approaches include:

### Fixed-Size Chunking

Divide text into sections containing a predefined number of tokens or characters.

### Recursive Chunking

Split text using progressively smaller separators while attempting to preserve natural document structure.

### Semantic Chunking

Divide content according to changes in meaning or topic.

### Overlapping Chunks

Allow adjacent chunks to share some content so that important context is less likely to be lost at boundaries.

There is no universally ideal chunk size. It should be evaluated against the documents and tasks being processed.

## 7. RAG Architecture

A simplified RAG architecture looks like this:

```text
DOCUMENT INGESTION

PDF / DOCX / TEXT
       |
       v
 TEXT EXTRACTION
       |
       v
     CHUNKING
       |
       v
 EMBEDDING MODEL
       |
       v
 VECTOR STORAGE


QUESTION ANSWERING

 USER QUESTION
       |
       v
 QUERY EMBEDDING
       |
       v
 DOCUMENT RETRIEVAL
       |
       v
 RETRIEVED CONTEXT
       |
       v
      LLM
       |
       v
 GENERATED ANSWER
       |
       v
 USER
```

This architecture can be extended with keyword search, reranking, metadata filters, citations, and human review.

## 8. RAG vs Traditional LLM Applications

| Feature | Traditional LLM | RAG Application |
|---|---|---|
| External documents | Not automatically available | Can retrieve relevant documents |
| Private knowledge bases | Requires additional integration | Can connect to external knowledge |
| Source references | Not guaranteed | Can return retrieved source references |
| Information retrieval | Not necessarily included | Core component |
| Implementation complexity | Often simpler | Requires retrieval infrastructure |

RAG does not automatically eliminate hallucinations. A model can still misunderstand retrieved passages or generate unsupported statements.

## 9. Practical Example: Building a Textbook Question Generator

Consider an educational platform that allows teachers to generate questions from selected textbooks.

A RAG-based workflow could look like this:

1. A teacher uploads a biology textbook.
2. The application extracts the textbook content.
3. The content is divided into manageable chunks.
4. Embeddings are generated and stored.
5. The teacher selects a chapter or topic.
6. The application retrieves relevant textbook passages.
7. An LLM generates suggested multiple-choice questions.
8. Each question is checked against its source material.
9. The teacher reviews and approves the questions.

The system can retain page numbers and chapter information so that reviewers can trace generated questions back to their original sources.

This approach can improve traceability, but it does not guarantee that generated questions are accurate.

## 10. Important RAG Challenges

### Poor Document Extraction

Incorrectly extracted text can affect retrieval quality.

### Inappropriate Chunk Sizes

Very small chunks may lose context, while very large chunks may introduce irrelevant information.

### Retrieval Errors

The application may retrieve passages that are similar in meaning but do not answer the question.

### Embedding Quality

An embedding model may not represent specialized terminology or multilingual content effectively.

### Hallucinations

The language model may produce unsupported claims even when relevant context is supplied.

### Data Isolation

Applications serving multiple schools must ensure that one school's documents cannot be retrieved by another school.

### Evaluation

RAG systems should be tested for retrieval relevance, answer correctness, source alignment, and response quality.

## 11. Key Takeaways

- RAG combines information retrieval with language generation.
- Document ingestion prepares external knowledge for searching.
- Chunking divides documents into manageable sections.
- Embeddings enable semantic similarity search.
- Vector databases support efficient vector retrieval.
- Retrieved passages provide context to language models.
- Source references improve traceability.
- RAG requires evaluation and does not guarantee factual accuracy.

## 12. Further Reading

1. [Retrieval-Augmented Generation for Knowledge-Intensive NLP Tasks](https://arxiv.org/abs/2005.11401) – Original RAG research paper.
2. [Hugging Face – RAG Documentation](https://huggingface.co/docs/transformers/model_doc/rag)
3. [Qdrant Documentation](https://qdrant.tech/documentation/)
4. [Microsoft – Retrieval-Augmented Generation](https://learn.microsoft.com/en-us/azure/search/retrieval-augmented-generation-overview)

---

**Document status:** Initial educational guide.

**Project:** [Open Education AI Toolkit](https://github.com/modibboyusuph/open-education-ai-toolkit)
