import express from "express";
import fs from "fs";
import cors from "cors";
import dotenv from "dotenv";
import ollama from "ollama";

dotenv.config();

const app = express();
app.use(express.json());
app.use(cors());

const PORT = 3000;

// đọc JSON 1 lần khi khởi động server
let products = [];
try {
  const rawData = fs.readFileSync("./product.json", "utf8");
  const db = JSON.parse(rawData);
  products = db.products || [];
} catch (err) {
  console.error("❌ Lỗi đọc product.json:", err.message);
}

// Hàm lọc sản phẩm theo từ khóa
function findProducts(keyword) {
  const lowerKeyword = keyword.toLowerCase();
  const filtered = products.filter(p => p.name.toLowerCase().includes(lowerKeyword));
  return filtered.slice(0, 3); // tối đa 3 sản phẩm
}

app.get("/", (req, res) => {
  res.send("✅ Chatbot server đang chạy với Ollama local...");
});

app.post("/chat", async (req, res) => {
  const mess = req.body.message || "";

  // Tìm sản phẩm trước khi gửi prompt
  const matchedProducts = findProducts(mess);

  let productListText = "";
  if (matchedProducts.length > 0) {
    productListText = matchedProducts
      .map(p => `${p.name} <a href="${p.url}">Xem chi tiết</a>`)
      .join("\n");
  } else {
    // fallback: lấy 2 sản phẩm ngẫu nhiên nếu không tìm thấy
    const fallback = products.slice(0, 2);
    productListText = fallback
      .map(p => `${p.name} <a href="${p.url}">Xem chi tiết</a>`)
      .join("\n");
  }

  const prompt = `Danh sách sản phẩm phù hợp:
${productListText}

Khách hỏi: "${mess}".
👉 Viết ngắn gọn, thân thiện, gợi ý sản phẩm nếu có, không trả về "không tìm thấy".`;

  try {
    const response = await ollama.chat({
      model: "llama3", // dùng model local bạn đã tải
      messages: [{ role: "user", content: prompt }],
    });

    const reply = response.message?.content || "Xin lỗi, không tìm thấy sản phẩm phù hợp.";
    res.json({ reply });
  } catch (err) {
    console.error("❌ Lỗi gọi Ollama:", err.message);
    res.status(500).json({ error: "Lỗi khi gọi Ollama API" });
  }
});

app.listen(PORT, () => {
  console.log(`🚀 Server chạy tại: http://localhost:${PORT}`);
});