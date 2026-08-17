const fs = require('fs');
const path = require('path');
const { marked } = require('marked');

const weekDir = path.join(__dirname, '..');
const mdFiles = ['Day_1.md', 'Day_2_Notes.md', 'Day_3_Notes.md', 'Day_4_Notes.md', 'Day_5_Notes.md'];

let combinedMd = '# POF Internship - Week 1 Complete Notes\n\n';

for (const file of mdFiles) {
    const filePath = path.join(weekDir, file);
    if (fs.existsSync(filePath)) {
        let content = fs.readFileSync(filePath, 'utf8');
        
        // Convert image paths to base64
        content = content.replace(/!\[([^\]]+)\]\((screenshots\/[^)]+)\)/g, (match, alt, imgPath) => {
            const absoluteImgPath = path.join(weekDir, imgPath);
            if (fs.existsSync(absoluteImgPath)) {
                const ext = path.extname(absoluteImgPath).replace('.', '');
                const base64 = fs.readFileSync(absoluteImgPath, 'base64');
                return `![${alt}](data:image/${ext};base64,${base64})`;
            }
            return match; // Return as is if file not found
        });
        
        combinedMd += content + '\n\n---\n\n';
    }
}

const htmlContent = `
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Week 1 Complete Notes</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; max-width: 900px; margin: 0 auto; padding: 20px; }
        h1, h2, h3 { color: #2c3e50; }
        code { background-color: #f4f4f4; padding: 2px 4px; border-radius: 4px; font-family: Consolas, monospace; }
        pre { background-color: #f4f4f4; padding: 10px; border-radius: 4px; overflow-x: auto; }
        img { max-width: 100%; height: auto; border: 1px solid #ddd; margin: 10px 0; }
        table { border-collapse: collapse; width: 100%; margin: 15px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    ${marked(combinedMd)}
</body>
</html>
`;

fs.writeFileSync(path.join(weekDir, 'Week_1_Complete_Notes.html'), htmlContent);
console.log('Successfully created Week_1_Complete_Notes.html');
