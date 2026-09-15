function fileKey(file) {
    return `${file.name}-${file.size}-${file.lastModified}`;
}

function setInputFiles(input, files) {
    const dataTransfer = new DataTransfer();
    files.forEach(file => dataTransfer.items.add(file));
    input.files = dataTransfer.files;
    return Array.from(input.files);
}

function appendUniqueFiles(input, files) {
    const currentFiles = Array.from(input.files || []);
    const currentKeys = new Set(currentFiles.map(fileKey));
    const uniqueFiles = files.filter(file => !currentKeys.has(fileKey(file)));

    return {
        added: uniqueFiles,
        files: setInputFiles(input, [...currentFiles, ...uniqueFiles])
    };
}

function removeFileAt(input, index) {
    const files = Array.from(input.files || []);
    files.splice(index, 1);
    return setInputFiles(input, files);
}

function moveFile(input, fromIndex, toIndex) {
    const files = Array.from(input.files || []);
    if (fromIndex === toIndex || fromIndex < 0 || toIndex < 0 || fromIndex >= files.length || toIndex >= files.length) {
        return files;
    }

    const [file] = files.splice(fromIndex, 1);
    files.splice(toIndex, 0, file);
    return setInputFiles(input, files);
}

window.ToolboxFileQueue = {
    appendUniqueFiles,
    fileKey,
    moveFile,
    removeFileAt,
    setInputFiles
};
