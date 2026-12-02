# Graph Report - pertemuan-10  (2026-12-02)

## Corpus Check
- 11 files · ~2,073 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 1 file(s) not represented in the graph (top: .css 1)

## Summary
- 43 nodes · 41 edges · 12 communities (1 shown, 11 thin omitted)
- Extraction: 100% EXTRACTED · 0% INFERRED · 0% AMBIGUOUS
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- script.js
- Pesanan
- Produk
- Minuman
- Makanan

## God Nodes (most connected - your core abstractions)
1. `Produk` - 14 edges
2. `Pesanan` - 9 edges
3. `Minuman` - 6 edges
4. `Makanan` - 4 edges
5. `tombolMenu` - 1 edges
6. `nav` - 1 edges
7. `formPesan` - 1 edges

## Surprising Connections (you probably didn't know these)
- `Makanan` --inherits--> `Produk`  [EXTRACTED]
  classes/makanan.php → classes/produk.php
- `Minuman` --inherits--> `Produk`  [EXTRACTED]
  classes/minuman.php → classes/produk.php

## Import Cycles
- None detected.

## Communities (12 total, 11 thin omitted)

### Community 0 - "script.js"
Cohesion: 0.50
Nodes (3): formPesan, nav, tombolMenu

## Knowledge Gaps
- **11 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Produk` connect `Produk` to `Minuman`, `Makanan`, `.keterangan`, `Pesanan`?**
  _High betweenness centrality (0.453) - this node is a cross-community bridge._
- **Why does `Minuman` connect `Minuman` to `Produk`, `.keterangan`?**
  _High betweenness centrality (0.131) - this node is a cross-community bridge._