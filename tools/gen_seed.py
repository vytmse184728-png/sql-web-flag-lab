import random
from pathlib import Path

ADJS = [
    "Ultra", "Pro", "Lite", "Smart", "Compact", "Wireless", "Ergonomic", "Durable", "Premium", "Portable",
    "Mechanical", "RGB", "Minimal", "Rugged", "Sleek", "Eco", "Gaming", "Secure", "Rechargeable", "Foldable"
]

NOUNS = [
    "Keyboard", "Mouse", "Headset", "Monitor", "SSD", "USB Drive", "Router", "Webcam", "Speaker", "Microphone",
    "Desk Lamp", "Power Bank", "Laptop Stand", "External HDD", "Docking Station", "USB Hub", "Charger", "Wi-Fi Extender"
]

FEATURES = [
    "USB-C", "Bluetooth 5.3", "2.4GHz", "NVMe", "IPS panel", "75Hz", "1080p", "4K", "Fast charging",
    "Noise reduction", "Low-profile keys", "Anti-ghosting", "Aluminum body", "Long battery life"
]

BASE_DESC = [
    "High performance and reliable for everyday use.",
    "Designed for comfort during long sessions.",
    "Great value with a clean minimalist design.",
    "Fast, stable, and easy to set up.",
    "Perfect for home, office, and travel.",
    "Built to last with a premium finish.",
]

PRICES = [
    19900, 49000, 99000, 129000, 199000, 299000, 399000, 499000,
    650000, 890000, 1290000, 1790000, 2490000, 3490000
]


def esc_sql(s: str) -> str:
    return s.replace("\\", "\\\\").replace("'", "''")


def product_name() -> str:
    return f"{random.choice(ADJS)} {random.choice(NOUNS)}"


def product_desc() -> str:
    f1, f2 = random.sample(FEATURES, 2)
    return f"{random.choice(BASE_DESC)} Features: {f1}, {f2}."


def chunked(seq, size):
    for i in range(0, len(seq), size):
        yield seq[i : i + size]


def main():
    # Set desired count by creating tools/SEED_COUNT.txt (one integer). Default: 2000
    count_file = Path("tools/SEED_COUNT.txt")
    n = int(count_file.read_text().strip()) if count_file.exists() else 2000

    batch = 500
    values = []
    for _ in range(n):
        name = esc_sql(product_name())
        price = random.choice(PRICES)
        desc = esc_sql(product_desc())
        values.append(f"('{name}', {price}, '{desc}')")

    out = []
    for part in chunked(values, batch):
        out.append(
            "INSERT INTO products (name, price, description) VALUES\n" + ",\n".join(part) + ";\n"
        )

    Path("data/seed.sql").write_text("".join(out), encoding="utf-8")
    print(f"Wrote data/seed.sql with {n} products (batch={batch}).")


if __name__ == "__main__":
    main()
